<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiSiswaController extends Controller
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

        $rows = DB::table('pendaftaran as p')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->leftJoin('nilai as n', 'n.id_pendaftaran', '=', 'p.id_pendaftaran')
            ->select(
                'p.id_pendaftaran',
                'e.nama_ekskul',
                'j.hari',
                'e.jam_mulai',
                'e.jam_selesai',
                'p.status',
                'n.nilai_angka',
                'n.keterangan'
            )
            ->where('p.id_siswa', $siswa->id_siswa)
            ->whereIn('p.status', ['menunggu','disetujui','ditolak'])
            ->orderByDesc('p.id_pendaftaran')
            ->get();

        return view('nilai_siswa.index', compact('user', 'rows'));
    }

    public function cetak()
    {
        if ($redir = $this->requireLogin()) return $redir;

        $user = $this->currentUser();
        if ((int)$user->level !== 2) abort(403, 'Hanya siswa.');

        $siswa = DB::table('siswa')->where('id_user', $user->id_user)->first();
        if (!$siswa) return redirect()->route('dashboard')->with('error', 'Data siswa tidak ditemukan.');

        $rows = DB::table('pendaftaran as p')
            ->join('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
            ->join('jadwal as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->leftJoin('nilai as n', 'n.id_pendaftaran', '=', 'p.id_pendaftaran')
            ->select(
                'e.nama_ekskul',
                'j.hari',
                'n.nilai_angka',
                'n.keterangan'
            )
            ->where('p.id_siswa', $siswa->id_siswa)
            ->where('p.status', 'disetujui')
            ->orderBy('e.nama_ekskul')
            ->get();

        return view('nilai_siswa.cetak', compact('user', 'rows'));
    }
}
