<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_kelas' => 'required|string|max:255']);
        Kelas::create($request->all());
        Log::create(['id_user' => Auth::id(), 'activity' => 'Create Kelas: ' . $request->nama_kelas, 'ip_address' => $request->ip()]);
        return redirect()->route('kelas.index')->with('success', 'Kelas created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_kelas' => 'required|string|max:255']);
        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());
        Log::create(['id_user' => Auth::id(), 'activity' => 'Update Kelas: ' . $kelas->nama_kelas, 'ip_address' => $request->ip()]);
        return redirect()->route('kelas.index')->with('success', 'Kelas updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        $nama = $kelas->nama_kelas;
        $kelas->delete();
        Log::create(['id_user' => Auth::id(), 'activity' => 'Delete Kelas: ' . $nama, 'ip_address' => $request->ip()]);
        return redirect()->route('kelas.index')->with('success', 'Kelas deleted successfully.');
    }
}
