<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('jurusan.index', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_jurusan' => 'required|string|max:255']);
        Jurusan::create($request->all());
        Log::create(['id_user' => Auth::id(), 'activity' => 'Create Jurusan: ' . $request->nama_jurusan, 'ip_address' => $request->ip()]);
        return redirect()->route('jurusan.index')->with('success', 'Jurusan created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_jurusan' => 'required|string|max:255']);
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update($request->all());
        Log::create(['id_user' => Auth::id(), 'activity' => 'Update Jurusan: ' . $jurusan->nama_jurusan, 'ip_address' => $request->ip()]);
        return redirect()->route('jurusan.index')->with('success', 'Jurusan updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $nama = $jurusan->nama_jurusan;
        $jurusan->delete();
        Log::create(['id_user' => Auth::id(), 'activity' => 'Delete Jurusan: ' . $nama, 'ip_address' => $request->ip()]);
        return redirect()->route('jurusan.index')->with('success', 'Jurusan deleted successfully.');
    }
}
