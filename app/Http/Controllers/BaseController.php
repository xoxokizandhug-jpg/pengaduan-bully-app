<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class BaseController extends Controller
{
    protected function auth()
    {
        return session('auth');
    }

    protected function requireLogin()
    {
        if (!session()->has('auth')) {
            return redirect()->route('login');
        }
        return null;
    }

    protected function levelIs(array $allowed): bool
    {
        $auth = $this->auth();
        if (!$auth) return false;

        // allowed bisa ['admin','siswa'] ATAU [1,2]
        $lvl = $auth['level'] ?? null;
        $name = $auth['nama_level'] ?? '';

        foreach ($allowed as $a) {
            if (is_int($a) && $lvl === $a) return true;
            if (is_string($a) && strtolower($a) === strtolower($name)) return true;
        }
        return false;
    }
}
