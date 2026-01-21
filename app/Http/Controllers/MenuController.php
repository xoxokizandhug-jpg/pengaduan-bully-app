<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('id_menu')->get();
        return view('menu.index', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:menu,id_menu'
        ]);

        Menu::create($request->all());

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Create Menu: ' . $request->nama_menu,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('menu.index')->with('success', 'Menu created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:menu,id_menu'
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update($request->all());

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Update Menu: ' . $menu->nama_menu,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('menu.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $nama = $menu->nama_menu;
        $menu->delete();

        Log::create([
            'id_user' => Auth::id(),
            'activity' => 'Delete Menu: ' . $nama,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('menu.index')->with('success', 'Menu deleted successfully.');
    }
}
