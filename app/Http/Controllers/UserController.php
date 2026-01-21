<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Level;
use App\Models\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('level_user')->get();
        $levels = Level::all();
        return view('user.index', compact('users', 'levels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user',
            'password' => 'required|string|min:6',
            'level' => 'required|exists:level,id_level',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'level' => $request->level,
        ]);

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Create User: ' . $request->username,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user,username,' . $id . ',id_user',
            'level' => 'required|exists:level,id_level',
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'level' => $request->level,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Update User: ' . $user->username,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $username = $user->username;
        $user->delete();

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Delete User: ' . $username,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}
