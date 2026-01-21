<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LihatEkskulSiswaController extends Controller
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

    public function index(Request $request)
    {
        if ($redir = $this->requireLogin()) return $redir;

        $user = $this->currentUser();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Session user tidak valid, silakan login ulang.');
        }

        // Hanya admin & walikelas yang boleh lihat
        if (!in_array((int)$user->level, [1, 4], true)) {
            abort(403, 'Tidak punya akses.');
        }

        // Dropdown rombel
        $rombels = DB::table('rombel as r')
            ->leftJoin('kelas as k', 'k.id_kelas', '=', 'r.id_kelas')
            ->leftJoin('jurusan as j', 'j.id_jurusan', '=', 'r.id_jurusan')
            ->select(
                'r.id_rombel',
                'r.nama_rombel',
                'k.nama_kelas',
                'j.nama_jurusan'
            )
            ->orderBy('k.nama_kelas')
            ->orderBy('j.nama_jurusan')
            ->orderBy('r.nama_rombel')
            ->get();

        $rombelId = (int) ($request->query('rombel') ?? 0);

        // Data siswa + ekskul yang DISSETUJUI (sesuai alur: siswa -> pendaftaran -> ekskul/jadwal)
        $rows = collect();

        if ($rombelId > 0) {
            // list siswa dalam rombel tsb
            // lalu join pendaftaran disetujui (jika belum ada, tetap tampil)
            $rows = DB::table('siswa as s')
                ->join('user as u', 'u.id_user', '=', 's.id_user')
                ->join('rombel as r', 'r.id_rombel', '=', 's.id_rombel')
                ->leftJoin('kelas as k', 'k.id_kelas', '=', 'r.id_kelas')
                ->leftJoin('jurusan as jrs', 'jrs.id_jurusan', '=', 'r.id_jurusan')

                ->leftJoin('pendaftaran as p', function ($join) {
                    $join->on('p.id_siswa', '=', 's.id_siswa')
                         ->where('p.status', '=', 'disetujui');
                })
                ->leftJoin('ekskul as e', 'e.id_ekskul', '=', 'p.id_ekskul')
                ->leftJoin('jadwal as jd', 'jd.id_jadwal', '=', 'p.id_jadwal')

                ->where('s.id_rombel', $rombelId)
                ->select(
                    's.id_siswa',
                    's.nis',
                    'u.nama as nama_siswa',
                    'u.username',
                    'r.nama_rombel',
                    'k.nama_kelas',
                    'jrs.nama_jurusan',
                    'e.nama_ekskul',
                    'jd.hari',
                    'e.jam_mulai',
                    'e.jam_selesai'
                )
                ->orderBy('u.nama')
                ->get()
                ->groupBy('id_siswa')
                ->map(function ($items) {
                    $first = $items->first();

                    // kumpulkan ekskul (bisa 0..4)
                    $ekskulList = $items->filter(fn($x) => !empty($x->nama_ekskul))
                        ->map(function ($x) {
                            $hari = $x->hari ?? '-';
                            $jm = $x->jam_mulai ?? '';
                            $js = $x->jam_selesai ?? '';
                            $jam = ($jm && $js) ? ($jm.' - '.$js) : '';
                            return trim(($x->nama_ekskul ?? '-') . " ({$hari}) " . $jam);
                        })
                        ->unique()
                        ->values();

                    return (object) [
                        'id_siswa' => $first->id_siswa,
                        'nis' => $first->nis,
                        'nama_siswa' => $first->nama_siswa,
                        'username' => $first->username,
                        'rombel' => $first->nama_rombel,
                        'kelas' => $first->nama_kelas,
                        'jurusan' => $first->nama_jurusan,
                        'ekskul' => $ekskulList,
                    ];
                })
                ->values();
        }

        return view('lihat_ekskul_siswa.index', [
            'user' => $user,
            'rombels' => $rombels,
            'rombelId' => $rombelId,
            'rows' => $rows,
        ]);
    }
}
