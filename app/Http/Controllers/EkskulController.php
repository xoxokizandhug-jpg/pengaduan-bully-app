<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use App\Models\Guru;
use Illuminate\Http\Request;

class EkskulController extends Controller
{
    public function index()
    {
        $ekskul = Ekskul::with('guru.user')->orderBy('id_ekskul', 'desc')->get();
        return view('ekskul.index', compact('ekskul'));
    }

    public function create()
    {
        // ambil daftar instruktur dari guru + user
        $guru = Guru::with('user')->orderBy('id_guru', 'desc')->get();
        return view('ekskul.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ekskul' => ['required', 'string', 'max:255'],
            'id_guru' => ['required', 'integer'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
        ]);

        Ekskul::create([
            'nama_ekskul' => $request->nama_ekskul,
            'id_guru' => $request->id_guru,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = Ekskul::findOrFail($id);
        $guru = Guru::with('user')->orderBy('id_guru', 'desc')->get();

        return view('ekskul.edit', compact('data', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ekskul' => ['required', 'string', 'max:255'],
            'id_guru' => ['required', 'integer'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
        ]);

        $data = Ekskul::findOrFail($id);
        $data->update([
            'nama_ekskul' => $request->nama_ekskul,
            'id_guru' => $request->id_guru,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil diupdate.');
    }

    public function destroy($id)
    {
        $data = Ekskul::findOrFail($id);
        $data->delete();

        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil dihapus.');
    }
}
