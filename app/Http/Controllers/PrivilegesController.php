<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Level;
use App\Models\Menu;
use App\Models\Privileges;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrivilegesController extends Controller
{
    public function index()
    {
        $level = Level::all();
        $menu = Menu::all(); // Removed orderBy('urutan') as column doesn't exist
        
        // Build a quick lookup for existing privileges
        // Format: $privileges[level_id][menu_id] = true
        $rawPrivileges = Privileges::all();
        $privileges = [];
        foreach ($rawPrivileges as $p) {
            $privileges[$p->id_level][$p->id_menu] = true;
        }

        return view('privileges.index', compact('level', 'menu', 'privileges'));
    }

    public function store(Request $request)
    {
        // Expecting an array of data: [ {level, menu, checked}, ... ]
        $data = $request->input('data');

        if (!is_array($data)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid data format'], 400);
        }

        DB::beginTransaction();
        try {
            foreach ($data as $item) {
                $id_level = $item['level'];
                $id_menu = $item['menu'];
                $checked = $item['checked'];

                if ($checked) {
                    // Create if not exists
                    Privileges::firstOrCreate([
                        'id_level' => $id_level,
                        'id_menu' => $id_menu
                    ]);
                } else {
                    // Delete if exists
                    Privileges::where('id_level', $id_level)
                              ->where('id_menu', $id_menu)
                              ->delete();
                }
            }
            
            Log::create([
                'id_user' => Auth::id(),
                'activity' => 'Update Privileges',
                'ip_address' => $request->ip()
            ]);

            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
