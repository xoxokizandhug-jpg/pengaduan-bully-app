<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kesiswaan;
use App\Models\User;
use App\Models\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KesiswaanController extends Controller
{
    public function index()
    {
        $kesiswaan = Kesiswaan::with('user')->get();
        return view('kesiswaan.index', compact('kesiswaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user',
            'password' => 'required|string|min:6',
            'nik' => 'required|string|unique:kesiswaan',
        ]);

        DB::beginTransaction();
        try {
            // 1. Create User
            $user = User::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'level' => 4, // Kesiswaan Level ID
            ]);

            // 2. Create Kesiswaan
            Kesiswaan::create([
                'id_user' => $user->id_user,
                'nik' => $request->nik,
            ]);

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Create Kesiswaan: ' . $request->nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('kesiswaan.index')->with('success', 'Kesiswaan created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating kesiswaan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $kesiswaan = Kesiswaan::findOrFail($id);
        $user = $kesiswaan->user;

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user,username,' . $user->id_user . ',id_user',
            'nik' => 'required|string|unique:kesiswaan,nik,' . $id . ',id_kesiswaan',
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

            // Update Kesiswaan
            $kesiswaan->update([
                'nik' => $request->nik,
            ]);

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Update Kesiswaan: ' . $user->nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('kesiswaan.index')->with('success', 'Kesiswaan updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating kesiswaan: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $kesiswaan = Kesiswaan::findOrFail($id);
        $user = $kesiswaan->user;
        
        DB::beginTransaction();
        try {
            $nama = $user->nama;
            $kesiswaan->delete();
            $user->delete();

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Delete Kesiswaan: ' . $nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('kesiswaan.index')->with('success', 'Kesiswaan deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting kesiswaan: ' . $e->getMessage());
        }
    }
}
