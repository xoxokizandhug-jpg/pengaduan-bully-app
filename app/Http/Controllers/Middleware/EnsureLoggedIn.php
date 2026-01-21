<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserModel;

class EnsureLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = session('auth.id_user');
        if (!$id) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // Share user ke semua view (biar layout bisa pakai)
        $user = UserModel::find($id);
        if (!$user) {
            session()->forget('auth');
            return redirect()->route('login')->with('error', 'Session tidak valid. Login ulang ya.');
        }

        view()->share('authUser', $user);

        return $next($request);
    }
}
