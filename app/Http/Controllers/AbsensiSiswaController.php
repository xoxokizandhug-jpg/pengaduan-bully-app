<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AbsensiSiswaController extends Controller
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
        if ((int)$user->level !== 2) abort(403, 'Hanya siswa.');

        $siswa = DB::table('siswa')->where('id_user', $user->id_user)->first();
        if (!$siswa) return redirect()->route('dashboard')->with('error', 'Data siswa tidak ditemukan.');

        $rows = DB::table('absensi as a')
            ->join('pendaftaran as p', 'p.id_pendaftaran', '=', 'a.id_pendaftaran')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->select('a.tanggal','a.keterangan','e.nama_ekskul','j.hari')
            ->where('p.id_siswa', $siswa->id_siswa)
            ->orderByDesc('a.tanggal')
            ->get();

        return view('absensi_siswa.index', compact('user','rows'));
    }
}
