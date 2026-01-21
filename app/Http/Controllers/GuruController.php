<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\User;
use App\Models\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::with('user')->get();
        return view('guru.index', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user',
            'password' => 'required|string|min:6',
            'nik' => 'required|string|unique:guru',
        ]);

        DB::beginTransaction();
        try {
            // 1. Create User
            $user = User::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'level' => 3, // Guru Level ID
            ]);

            // 2. Create Guru
            Guru::create([
                'id_user' => $user->id_user,
                'nik' => $request->nik,
            ]);

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Create Guru: ' . $request->nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('guru.index')->with('success', 'Guru created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating guru: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $user = $guru->user;

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user,username,' . $user->id_user . ',id_user',
            'nik' => 'required|string|unique:guru,nik,' . $id . ',id_guru',
        ]);

        DB::beginTransaction();
        try {
            // Update User
            $userData = [
                'nama' => $request->nama,
                'username' => $request->username,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $user->update($userData);

            // Update Guru
            $guru->update([
                'nik' => $request->nik,
            ]);

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Update Guru: ' . $user->nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('guru.index')->with('success', 'Guru updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating guru: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $user = $guru->user;
        
        DB::beginTransaction();
        try {
            $nama = $user->nama;
            $guru->delete();
            $user->delete();

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Delete Guru: ' . $nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('guru.index')->with('success', 'Guru deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting guru: ' . $e->getMessage());
        }
    }
}
