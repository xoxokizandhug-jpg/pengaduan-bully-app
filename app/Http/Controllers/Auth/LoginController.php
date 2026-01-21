<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
{
    $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('username', $request->username)->first();

    if (!$user) {
        return back()->withErrors(['username' => 'Username tidak ditemukan.'])->onlyInput('username');
    }

    $input = $request->password;
    $db = (string) $user->password;

    // SUPPORT:
    // 1) DB simpan plaintext: "admin123"
    // 2) DB simpan md5: md5("admin123")
    $ok = hash_equals($db, $input) || hash_equals($db, md5($input));

    if (!$ok) {
        return back()->withErrors(['password' => 'Password salah.'])->onlyInput('username');
    }

    Auth::login($user, $request->boolean('remember'));
    $request->session()->regenerate();

    return redirect()->route('dashboard');
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
