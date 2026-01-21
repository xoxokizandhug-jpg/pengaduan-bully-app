<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class MasterController extends Controller
{
    // Batasi hanya tabel yang kamu izinkan
    private array $allowedTables = [
        'user',
        'level',
        'kelas',
        'jurusan',
        'rombel',
        'siswa',
        'guru',
        'kesiswaan',
    ];

    private function ensureAllowed(string $table): void
    {
        if (!in_array($table, $this->allowedTables, true)) {
            abort(404, 'Tabel tidak diizinkan atau tidak ditemukan.');
        }
    }

    private function getPrimaryKey(string $table): string
    {
        $db = DB::getDatabaseName();
        $pk = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', $db)
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', 'PRIMARY')
            ->value('COLUMN_NAME');

        if (!$pk) {
            $cols = DB::select("SHOW COLUMNS FROM `$table`");
            foreach ($cols as $c) {
                if (Str::startsWith($c->Field, 'id_')) return $c->Field;
            }
        }
        return $pk ?: 'id';
    }

    private function getColumns(string $table): array
    {
        return DB::select("SHOW COLUMNS FROM `$table`");
    }

    public function index($table)
    {
        $this->ensureAllowed($table);
        $pk = $this->getPrimaryKey($table);
        $rows = DB::table($table)->orderBy($pk, 'desc')->get();
        $cols = $this->getColumns($table);

        return view('master.index', [
            'table' => $table,
            'rows' => $rows,
            'cols' => $cols,
            'pk' => $pk
        ]);
    }

    public function create($table)
    {
        $this->ensureAllowed($table);
        $cols = $this->getColumns($table);
        
        // Prepare relations for Select2
        $relations = [];
        foreach ($cols as $c) {
            if (Str::startsWith($c->Field, 'id_') && $c->Key !== 'PRI') {
                $refTable = Str::after($c->Field, 'id_');
                // Handle special cases or standard naming
                // e.g. id_level -> table 'level'
                // id_guru -> table 'guru'
                
                // Check if table exists
                if (DB::getSchemaBuilder()->hasTable($refTable)) {
                     // Get display column
                     $refCols = DB::select("SHOW COLUMNS FROM `$refTable`");
                     $displayCol = 'id_' . $refTable; // default
                     foreach ($refCols as $rc) {
                         if (Str::startsWith($rc->Field, 'nama')) {
                             $displayCol = $rc->Field;
                             break;
                         }
                     }
                     $relations[$c->Field] = DB::table($refTable)->select('*')->get()->map(function($item) use ($refTable, $displayCol) {
                         $pk = 'id_' . $refTable;
                         $item->id = $item->$pk; 
                         $item->text = $item->$displayCol;
                         return $item;
                     });
                }
            }
        }

        return view('master.form', [
            'table' => $table,
            'cols' => $cols,
            'item' => null,
            'relations' => $relations
        ]);
    }

    public function store(Request $request, $table)
    {
        $this->ensureAllowed($table);
        $data = $request->except(['_token', '_method']);
        
        // Handle password hashing if exists
        if (isset($data['password'])) {
            if ($data['password']) {
                $data['password'] = bcrypt($data['password']);
            } else {
                unset($data['password']);
            }
        }

        // Handle file upload if any (simple implementation)
        // ...

        if ($request->id) {
            // Update
            $pk = $this->getPrimaryKey($table);
            DB::table($table)->where($pk, $request->id)->update($data);
        } else {
            // Create
            DB::table($table)->insert($data);
        }

        return redirect()->route('master.index', $table)->with('success', 'Data berhasil disimpan.');
    }
}
