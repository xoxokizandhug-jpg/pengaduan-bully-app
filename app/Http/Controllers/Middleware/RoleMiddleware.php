<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Pakai: ->middleware('role:admin') atau ('role:admin,instruktur')
     * Mapping level:
     * 1 admin
     * 2 siswa
     * 3 instruktur
     * 4 walikelas
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // kolom di tabel user kamu: level (int)
        $levelId = (int) ($user->level ?? 0);

        $map = [
            'admin' => 1,
            'siswa' => 2,
            'instruktur' => 3,
            'walikelas' => 4,
            'guru' => 4, // kalau kamu nyebut guru/walikelas, samain
        ];

        $allowed = [];
        foreach ($roles as $r) {
            $r = trim((string) $r);
            if ($r === '') continue;

            // boleh lewat angka langsung (misal role:1,3)
            if (ctype_digit($r)) {
                $allowed[] = (int) $r;
                continue;
            }

            if (isset($map[$r])) {
                $allowed[] = (int) $map[$r];
            }
        }

        if (empty($allowed)) {
            // kalau middleware kepanggil tapi param kosong, anggap deny
            abort(403, 'Role tidak valid.');
        }

        if (!in_array($levelId, $allowed, true)) {
            abort(403, 'Kamu tidak punya akses.');
        }

        return $next($request);
    }
}
