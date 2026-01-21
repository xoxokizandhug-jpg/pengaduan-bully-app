<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Level;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class LevelController extends Controller
{
    public function index()
    {
        $levels = Level::all();
        return view('level.index', compact('levels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_level' => 'required|string|max:255',
        ]);

        Level::create($request->all());

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Create Level: ' . $request->nama_level,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('level.index')->with('success', 'Level created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_level' => 'required|string|max:255',
        ]);

        $level = Level::findOrFail($id);
        $level->update($request->all());

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Update Level: ' . $level->nama_level,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('level.index')->with('success', 'Level updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $level = Level::findOrFail($id);
        $nama = $level->nama_level;
        $level->delete();

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Delete Level: ' . $nama,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('level.index')->with('success', 'Level deleted successfully.');
    }
}
