<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Support\AuthSession;

class RoleOnly
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $level = AuthSession::levelId();

        $map = [
            'admin'      => 1,
            'siswa'      => 2,
            'instruktur' => 3,
            'walikelas'  => 4,
        ];

        $allowed = collect($roles)
            ->map(fn($r) => $map[$r] ?? null)
            ->filter()
            ->values()
            ->all();

        if (!in_array($level, $allowed, true)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
