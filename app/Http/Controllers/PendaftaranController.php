<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    // LEVEL:
    // 1 admin
    // 2 siswa
    // 3 instruktur
    // 4 walikelas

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

    private function requireLevel(array $allowed)
    {
        $lvl = (int) session('user_level');
        if (!in_array($lvl, $allowed, true)) {
            abort(403, 'Tidak punya akses.');
        }
    }

    public function index()
    {
        if ($redir = $this->requireLogin()) return $redir;

        $user = $this->currentUser();
        if (!$user) return redirect()->route('login')->with('error', 'Session tidak valid, login ulang.');

        $lvl = (int) $user->level;

        // SISWA: lihat pendaftaran sendiri
        if ($lvl === 2) {
            $siswa = DB::table('siswa')->where('id_user', $user->id_user)->first();

            $rows = DB::table('pendaftaran as p')
                ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
                ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
                ->leftJoin('user as uacc', 'uacc.id_user', '=', 'p.disetujui_oleh')
                ->select(
                    'p.*',
                    'e.nama_ekskul',
                    'e.jam_mulai',
                    'e.jam_selesai',
                    'j.hari',
                    'j.aktif',
                    'uacc.nama as disetujui_oleh_nama'
                )
                ->where('p.id_siswa', $siswa?->id_siswa ?? 0)
                ->orderByDesc('p.id_pendaftaran')
                ->get();

            return view('pendaftaran.index', [
                'user' => $user,
                'mode' => 'siswa',
                'rows' => $rows,
            ]);
        }

        // ADMIN / INSTRUKTUR boleh lihat
        if (!in_array($lvl, [1,3], true)) {
            abort(403, 'Tidak punya akses.');
        }

        $q = DB::table('pendaftaran as p')
            ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
            ->join('user as us', 'us.id_user', '=', 's.id_user') // nama siswa dari user
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->leftJoin('user as uacc', 'uacc.id_user', '=', 'p.disetujui_oleh')
            ->select(
                'p.*',
                'us.nama as nama_siswa',
                'us.username as username_siswa',
                'e.nama_ekskul',
                'e.jam_mulai',
                'e.jam_selesai',
                'j.hari',
                'j.aktif',
                'uacc.nama as disetujui_oleh_nama'
            )
            ->orderByDesc('p.id_pendaftaran');

        // INSTRUKTUR: hanya pendaftaran ekskul yang dia pegang
        if ($lvl === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if ($guru) {
                $q->where('e.id_guru', $guru->id_guru);
            } else {
                $q->whereRaw('1=0'); // kosong kalau belum ada guru mapping
            }
        }

        $rows = $q->get();

        return view('pendaftaran.index', [
            'user' => $user,
            'mode' => ($lvl === 1) ? 'admin' : 'instruktur',
            'rows' => $rows,
        ]);
    }

    public function create()
    {
        if ($redir = $this->requireLogin()) return $redir;

        $this->requireLevel([2]); // hanya siswa

        $user = $this->currentUser();
        $siswa = DB::table('siswa')->where('id_user', $user->id_user)->first();
        if (!$siswa) {
            return redirect()->route('pendaftaran.index')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Ambil jadwal aktif + join ekskul + nama instruktur
        $jadwal = DB::table('jadwal as j')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'j.id_ekskul')
            ->leftJoin('guru as g', 'g.id_guru', '=', 'e.id_guru')
            ->leftJoin('user as ug', 'ug.id_user', '=', 'g.id_user')
            ->select(
                'j.id_jadwal',
                'j.hari',
                'j.aktif',
                'e.id_ekskul',
                'e.nama_ekskul',
                'e.jam_mulai',
                'e.jam_selesai',
                'ug.nama as nama_instruktur'
            )
            ->where('j.aktif', 1)
            ->orderBy('j.hari')
            ->orderBy('e.nama_ekskul')
            ->get();

        return view('pendaftaran.create', [
            'user' => $user,
            'siswa' => $siswa,
            'jadwal' => $jadwal,
        ]);
    }

    public function store(Request $request)
    {
        if ($redir = $this->requireLogin()) return $redir;

        $this->requireLevel([2]); // hanya siswa

        $user = $this->currentUser();
        $siswa = DB::table('siswa')->where('id_user', $user->id_user)->first();
        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan.');
        }

        $request->validate([
            'id_jadwal' => ['required', 'integer'],
        ]);

        $j = DB::table('jadwal as j')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'j.id_ekskul')
            ->select('j.id_jadwal', 'j.id_ekskul', 'j.hari', 'j.aktif')
            ->where('j.id_jadwal', $request->id_jadwal)
            ->first();

        if (!$j || (int)$j->aktif !== 1) {
            return back()->withErrors(['id_jadwal' => 'Jadwal tidak valid / tidak aktif.'])->withInput();
        }

        // Max 4 ekskul per siswa (menunggu + disetujui dihitung)
        $count = DB::table('pendaftaran')
            ->where('id_siswa', $siswa->id_siswa)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->count();

        if ($count >= 4) {
            return back()->with('error', 'Maksimal 4 ekskul per siswa.')->withInput();
        }

        // Cegah daftar jadwal yang sama dobel (menunggu/disetujui)
        $exists = DB::table('pendaftaran')
            ->where('id_siswa', $siswa->id_siswa)
            ->where('id_jadwal', $j->id_jadwal)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamu sudah pernah daftar jadwal ini.')->withInput();
        }

        DB::table('pendaftaran')->insert([
            'id_siswa' => $siswa->id_siswa,
            'id_ekskul' => $j->id_ekskul,
            'id_jadwal' => $j->id_jadwal,
            'status' => 'menunggu',
            'disetujui_oleh' => null,
        ]);

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil. Status: menunggu.');
    }

    public function approve($id)
    {
        if ($redir = $this->requireLogin()) return $redir;

        $this->requireLevel([1,3]); // admin/instruktur

        $user = $this->currentUser();
        $lvl = (int) $user->level;

        $p = DB::table('pendaftaran as p')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->select('p.*', 'e.id_guru')
            ->where('p.id_pendaftaran', $id)
            ->first();

        if (!$p) return back()->with('error', 'Data pendaftaran tidak ditemukan.');

        // instruktur: hanya pendaftaran ekskul miliknya
        if ($lvl === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if (!$guru || (int)$p->id_guru !== (int)$guru->id_guru) {
                abort(403, 'Instruktur tidak boleh approve ekskul orang lain.');
            }
        }

        DB::table('pendaftaran')
            ->where('id_pendaftaran', $id)
            ->update([
                'status' => 'disetujui',
                'disetujui_oleh' => $user->id_user,
            ]);

        return back()->with('success', 'Pendaftaran disetujui.');
    }

    public function reject($id)
    {
        if ($redir = $this->requireLogin()) return $redir;

        $this->requireLevel([1,3]); // admin/instruktur

        $user = $this->currentUser();
        $lvl = (int) $user->level;

        $p = DB::table('pendaftaran as p')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->select('p.*', 'e.id_guru')
            ->where('p.id_pendaftaran', $id)
            ->first();

        if (!$p) return back()->with('error', 'Data pendaftaran tidak ditemukan.');

        if ($lvl === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if (!$guru || (int)$p->id_guru !== (int)$guru->id_guru) {
                abort(403, 'Instruktur tidak boleh tolak ekskul orang lain.');
            }
        }

        DB::table('pendaftaran')
            ->where('id_pendaftaran', $id)
            ->update([
                'status' => 'ditolak',
                'disetujui_oleh' => $user->id_user,
            ]);

        return back()->with('success', 'Pendaftaran ditolak.');
    }
}
