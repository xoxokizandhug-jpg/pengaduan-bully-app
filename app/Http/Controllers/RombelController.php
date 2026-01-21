<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Guru;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    public function index()
    {
        $rombels = Rombel::with(['kelas','jurusan','guru'])->orderBy('id_rombel','desc')->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $jurusan = Jurusan::orderBy('nama_jurusan')->get();
        $gurus = Guru::whereHas('user')->with('user')->get(); // Get only gurus with linked users

        return view('rombel.index', compact('rombels','kelas','jurusan','gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer',
            'id_jurusan' => 'required|integer',
            'nama_rombel' => 'required|max:255',
            'id_guru' => 'nullable|integer', // Wali Kelas
        ]);

        Rombel::create($request->only('id_kelas','id_jurusan','nama_rombel', 'id_guru'));
        return back()->with('success', 'Rombel ditambahkan');
    }

    public function edit(Rombel $rombel)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $jurusan = Jurusan::orderBy('nama_jurusan')->get();
        return view('master.rombel.edit', ['row' => $rombel, 'kelas'=>$kelas, 'jurusan'=>$jurusan]);
    }

    public function update(Request $request, Rombel $rombel)
    {
        $request->validate([
            'id_kelas' => 'required|integer',
            'id_jurusan' => 'required|integer',
            'nama_rombel' => 'required|max:255',
            'id_guru' => 'nullable|integer', // Wali Kelas
        ]);

        $rombel->update($request->only('id_kelas','id_jurusan','nama_rombel', 'id_guru'));
        return redirect()->route('rombel.index')->with('success', 'Rombel diupdate');
    }

    public function destroy(Rombel $rombel)
    {
        $rombel->delete();
        return back()->with('success', 'Rombel dihapus');
    }
}
