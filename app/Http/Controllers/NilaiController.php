<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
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

    private function requireLevel(array $allowed)
    {
        $user = $this->currentUser();
        if (!$user) abort(403, 'Tidak punya akses.');
        if (!in_array((int)$user->level, $allowed, true)) abort(403, 'Tidak punya akses.');
        return $user;
    }

    public function index()
    {
        if ($redir = $this->requireLogin()) return $redir;
        $user = $this->requireLevel([1,3]); // admin/instruktur

        // daftar pendaftaran DISSETUJUI (instruktur dibatasi ekskul miliknya)
        $q = DB::table('pendaftaran as p')
            ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
            ->join('user as us', 'us.id_user', '=', 's.id_user')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->leftJoin('nilai as n', 'n.id_pendaftaran', '=', 'p.id_pendaftaran')
            ->select(
                'p.id_pendaftaran',
                'p.status',
                'us.nama as nama_siswa',
                'us.username as username_siswa',
                'e.nama_ekskul',
                'j.hari',
                'e.jam_mulai',
                'e.jam_selesai',
                'n.id_nilai',
                'n.nilai_angka',
                'n.keterangan'
            )
            ->where('p.status', 'disetujui')
            ->orderByDesc('p.id_pendaftaran');

        if ((int)$user->level === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if ($guru) {
                $q->where('e.id_guru', $guru->id_guru);
            } else {
                $q->whereRaw('1=0');
            }
        }

        $rows = $q->get();

        return view('nilai.index', compact('rows', 'user'));
    }

    public function store(Request $request)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $user = $this->requireLevel([1,3]);

        $request->validate([
            'id_pendaftaran' => ['required', 'integer'],
            'nilai_angka' => ['required', 'integer', 'min:0', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        // pastikan pendaftaran ada & disetujui & (instruktur) miliknya
        $p = DB::table('pendaftaran as p')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->select('p.id_pendaftaran', 'p.status', 'e.id_guru')
            ->where('p.id_pendaftaran', $request->id_pendaftaran)
            ->first();

        if (!$p || $p->status !== 'disetujui') {
            return back()->with('error', 'Pendaftaran tidak valid / belum disetujui.');
        }

        if ((int)$user->level === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if (!$guru || (int)$p->id_guru !== (int)$guru->id_guru) {
                abort(403, 'Instruktur tidak boleh input nilai ekskul orang lain.');
            }
        }

        $exists = DB::table('nilai')->where('id_pendaftaran', $p->id_pendaftaran)->first();

        if ($exists) {
            DB::table('nilai')
                ->where('id_pendaftaran', $p->id_pendaftaran)
                ->update([
                    'nilai_angka' => (int)$request->nilai_angka,
                    'keterangan' => $request->keterangan,
                    'dibuat_oleh' => $user->id_user,
                ]);
        } else {
            DB::table('nilai')->insert([
                'id_pendaftaran' => $p->id_pendaftaran,
                'nilai_angka' => (int)$request->nilai_angka,
                'keterangan' => $request->keterangan,
                'dibuat_oleh' => $user->id_user,
            ]);
        }

        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function cetak(Request $request)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $user = $this->requireLevel([1,3]);

        $ekskulId = (int) ($request->query('ekskul') ?? 0);

        // dropdown ekskul (instruktur dibatasi ekskul dia)
        $ekskulQ = DB::table('ekskul as e')
            ->leftJoin('guru as g', 'g.id_guru', '=', 'e.id_guru')
            ->leftJoin('user as ug', 'ug.id_user', '=', 'g.id_user')
            ->select('e.id_ekskul', 'e.nama_ekskul', 'ug.nama as nama_instruktur')
            ->orderBy('e.nama_ekskul');

        if ((int)$user->level === 3) {
            $guru = DB::table('guru')->where('id_user', $user->id_user)->first();
            if ($guru) $ekskulQ->where('e.id_guru', $guru->id_guru);
            else $ekskulQ->whereRaw('1=0');
        }

        $ekskulList = $ekskulQ->get();

        $rows = collect();
        if ($ekskulId > 0) {
            $rows = DB::table('nilai as n')
                ->join('pendaftaran as p', 'p.id_pendaftaran', '=', 'n.id_pendaftaran')
                ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
                ->join('user as us', 'us.id_user', '=', 's.id_user')
                ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
                ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
                ->select(
                    'us.nama as nama_siswa',
                    'us.username as username_siswa',
                    'j.hari',
                    'n.nilai_angka',
                    'n.keterangan'
                )
                ->where('p.status', 'disetujui')
                ->where('e.id_ekskul', $ekskulId)
                ->orderBy('us.nama')
                ->get();
        }

        return view('nilai.cetak', compact('user', 'ekskulList', 'ekskulId', 'rows'));
    }
}
