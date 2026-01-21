<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    private function currentUser()
    {
        $id = session('user_id');
        if (!$id) return null;

        return DB::table('user')->where('id_user', $id)->first();
    }

    private function requireLogin()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }
        return null;
    }

    public function index()
    {
        if ($redir = $this->requireLogin()) return $redir;

        $user = $this->currentUser();

        // yang boleh absensi: admin(1) & instruktur(3)
        if (!in_array((int)$user->level, [1,3], true)) {
            abort(403, 'Hanya admin/instruktur yang bisa akses absensi.');
        }

        // list pendaftaran yang disetujui (instruktur -> hanya ekskul dia)
        $q = DB::table('pendaftaran as p')
            ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
            ->join('user as us', 'us.id_user', '=', 's.id_user')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->select(
                'p.id_pendaftaran',
                'p.status',
                'us.nama as nama_siswa',
                'us.username as username_siswa',
                'e.nama_ekskul',
                'e.jam_mulai',
                'e.jam_selesai',
                'j.hari'
            )
            ->where('p.status', 'disetujui')
            ->orderBy('e.nama_ekskul')
            ->orderBy('us.nama');

        if ((int)$user->level === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if ($guru) {
                $q->where('e.id_guru', $guru->id_guru);
            } else {
                $q->whereRaw('1=0');
            }
        }

        $pendaftaran = $q->get();

        // list absensi terakhir (optional) biar keliatan
        $absensi = DB::table('absensi as a')
            ->join('pendaftaran as p', 'p.id_pendaftaran', '=', 'a.id_pendaftaran')
            ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
            ->join('user as us', 'us.id_user', '=', 's.id_user')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->select(
                'a.*',
                'us.nama as nama_siswa',
                'e.nama_ekskul'
            )
            ->orderByDesc('a.tanggal')
            ->limit(50)
            ->get();

        return view('absensi.index', [
            'user' => $user,
            'pendaftaran' => $pendaftaran,
            'absensi' => $absensi,
        ]);
    }

    public function create($id_pendaftaran)
    {
        if ($redir = $this->requireLogin()) return $redir;

        $user = $this->currentUser();
        if (!in_array((int)$user->level, [1,3], true)) {
            abort(403, 'Hanya admin/instruktur yang bisa input absensi.');
        }

        $p = DB::table('pendaftaran as p')
            ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
            ->join('user as us', 'us.id_user', '=', 's.id_user')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->select(
                'p.*',
                'us.nama as nama_siswa',
                'e.nama_ekskul',
                'j.hari',
                'e.id_guru'
            )
            ->where('p.id_pendaftaran', $id_pendaftaran)
            ->first();

        if (!$p) return back()->with('error', 'Pendaftaran tidak ditemukan.');
        if ($p->status !== 'disetujui') return back()->with('error', 'Absensi hanya untuk pendaftaran yang disetujui.');

        // instruktur: pastikan ekskul miliknya
        if ((int)$user->level === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if (!$guru || (int)$p->id_guru !== (int)$guru->id_guru) {
                abort(403, 'Instruktur tidak boleh absensi ekskul orang lain.');
            }
        }

        // daftar absensi existing untuk pendaftaran ini
        $list = DB::table('absensi')
            ->where('id_pendaftaran', $id_pendaftaran)
            ->orderByDesc('tanggal')
            ->get();

        return view('absensi.create', [
            'user' => $user,
            'p' => $p,
            'list' => $list,
        ]);
    }

    public function store(Request $request, $id_pendaftaran)
    {
        if ($redir = $this->requireLogin()) return $redir;

        $user = $this->currentUser();
        if (!in_array((int)$user->level, [1,3], true)) {
            abort(403, 'Hanya admin/instruktur yang bisa input absensi.');
        }

        $request->validate([
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'], // hadir/sakit/izin/alpa dll
        ]);

        // validasi pendaftaran disetujui
        $p = DB::table('pendaftaran as p')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->select('p.*', 'e.id_guru')
            ->where('p.id_pendaftaran', $id_pendaftaran)
            ->first();

        if (!$p) return back()->with('error', 'Pendaftaran tidak ditemukan.');
        if ($p->status !== 'disetujui') return back()->with('error', 'Absensi hanya untuk pendaftaran yang disetujui.');

        if ((int)$user->level === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if (!$guru || (int)$p->id_guru !== (int)$guru->id_guru) {
                abort(403, 'Instruktur tidak boleh absensi ekskul orang lain.');
            }
        }

        // Cegah double absensi di tanggal yang sama untuk pendaftaran yang sama
        $exists = DB::table('absensi')
            ->where('id_pendaftaran', $id_pendaftaran)
            ->where('tanggal', $request->tanggal)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Absensi tanggal itu sudah ada.')->withInput();
        }

        DB::table('absensi')->insert([
            'id_pendaftaran' => $id_pendaftaran,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('absensi.create', $id_pendaftaran)->with('success', 'Absensi berhasil disimpan.');
    }
}
