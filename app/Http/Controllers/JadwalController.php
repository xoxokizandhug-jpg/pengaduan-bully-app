<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Ekskul;

class JadwalController extends Controller
{
    private array $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat'];

    public function index()
    {
        $rows = Jadwal::with('ekskul')
            ->orderBy('hari')
            ->orderBy('id_jadwal','desc')
            ->get();

        return view('jadwal.index', [
            'rows' => $rows,
        ]);
    }

    public function create()
    {
        $ekskul = Ekskul::orderBy('nama_ekskul')->get();

        return view('jadwal.create', [
            'ekskul' => $ekskul,
            'hariList' => $this->hariList,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_ekskul' => ['required','integer'],
            'hari'      => ['required','string'],
            'aktif'     => ['nullable'],
        ]);

        Jadwal::create([
            'id_ekskul' => (int) $request->id_ekskul,
            'hari'      => $request->hari,
            'aktif'     => $request->boolean('aktif') ? 1 : 0,
        ]);

        return redirect()->route('jadwal.index')->with('success','Jadwal berhasil ditambah.');
    }

    public function edit($id)
    {
        $row = Jadwal::findOrFail($id);
        $ekskul = Ekskul::orderBy('nama_ekskul')->get();

        return view('jadwal.edit', [
            'row' => $row,
            'ekskul' => $ekskul,
            'hariList' => $this->hariList,
        ]);
    }

    public function update(Request $request, $id)
    {
        $row = Jadwal::findOrFail($id);

        $request->validate([
            'id_ekskul' => ['required','integer'],
            'hari'      => ['required','string'],
            'aktif'     => ['nullable'],
        ]);

        $row->update([
            'id_ekskul' => (int) $request->id_ekskul,
            'hari'      => $request->hari,
            'aktif'     => $request->boolean('aktif') ? 1 : 0,
        ]);

        return redirect()->route('jadwal.index')->with('success','Jadwal berhasil diupdate.');
    }

    public function destroy($id)
    {
        Jadwal::where('id_jadwal', $id)->delete();
        return redirect()->route('jadwal.index')->with('success','Jadwal berhasil dihapus.');
    }
}
