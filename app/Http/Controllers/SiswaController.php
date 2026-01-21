<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Rombel;
use App\Models\Level;
use App\Models\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with(['user', 'rombel.kelas', 'rombel.jurusan'])->get();
        $rombels = Rombel::with(['kelas', 'jurusan'])->get();
        return view('siswa.index', compact('siswa', 'rombels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user',
            'password' => 'required|string|min:6',
            'nis' => 'required|string|unique:siswa',
            'id_rombel' => 'required|exists:rombel,id_rombel',
        ]);

        DB::beginTransaction();
        try {
            // 1. Create User
            $user = User::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'level' => 2, // Siswa Level ID (Hardcoded based on seeder)
            ]);

            // 2. Create Siswa
            Siswa::create([
                'id_user' => $user->id_user,
                'nis' => $request->nis,
                'id_rombel' => $request->id_rombel,
            ]);

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Create Siswa: ' . $request->nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('siswa.index')->with('success', 'Siswa created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating siswa: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user;

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user,username,' . $user->id_user . ',id_user',
            'nis' => 'required|string|unique:siswa,nis,' . $id . ',id_siswa',
            'id_rombel' => 'required|exists:rombel,id_rombel',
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

            // Update Siswa
            $siswa->update([
                'nis' => $request->nis,
                'id_rombel' => $request->id_rombel,
            ]);

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Update Siswa: ' . $user->nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('siswa.index')->with('success', 'Siswa updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating siswa: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user;
        
        DB::beginTransaction();
        try {
            $nama = $user->nama;
            $siswa->delete();
            $user->delete();

            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Delete Siswa: ' . $nama,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('siswa.index')->with('success', 'Siswa deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting siswa: ' . $e->getMessage());
        }
    }
}
