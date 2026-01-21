<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Levels
        $levels = [
            ['nama_level' => 'Admin'],
            ['nama_level' => 'Siswa'],
            ['nama_level' => 'Guru'], // Wali Kelas implies Guru
            ['nama_level' => 'Kesiswaan'],
        ];
        DB::table('level')->insert($levels);

        // Seed Admin User
        DB::table('user')->insert([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'nama' => 'Administrator',
            'level' => 1, // Admin
        ]);

        // Seed Menus
        $menus = [
            ['nama_menu' => 'Dashboard', 'url' => 'dashboard', 'icon' => 'home', 'parent_id' => null],
            ['nama_menu' => 'User', 'url' => 'user', 'icon' => 'users', 'parent_id' => null],
            ['nama_menu' => 'Level', 'url' => 'level', 'icon' => 'layers', 'parent_id' => null],
            ['nama_menu' => 'Log All', 'url' => 'log-all', 'icon' => 'list', 'parent_id' => null],
            ['nama_menu' => 'Menu', 'url' => 'menu', 'icon' => 'grid', 'parent_id' => null],
            ['nama_menu' => 'Hak Akses Menu', 'url' => 'privileges', 'icon' => 'settings', 'parent_id' => null],
            ['nama_menu' => 'Siswa', 'url' => 'siswa', 'icon' => 'user', 'parent_id' => null],
            ['nama_menu' => 'Guru', 'url' => 'guru', 'icon' => 'user-check', 'parent_id' => null],
            ['nama_menu' => 'Kesiswaan', 'url' => 'kesiswaan', 'icon' => 'user-plus', 'parent_id' => null],
            ['nama_menu' => 'Kelas', 'url' => 'kelas', 'icon' => 'book', 'parent_id' => null],
            ['nama_menu' => 'Jurusan', 'url' => 'jurusan', 'icon' => 'briefcase', 'parent_id' => null],
            ['nama_menu' => 'Rombel', 'url' => 'rombel', 'icon' => 'users', 'parent_id' => null],
            ['nama_menu' => 'Pengaduan', 'url' => 'pengaduan', 'icon' => 'alert-circle', 'parent_id' => null],
            ['nama_menu' => 'Log', 'url' => 'log', 'icon' => 'file-text', 'parent_id' => null],
            ['nama_menu' => 'Laporan', 'url' => 'laporan', 'icon' => 'printer', 'parent_id' => null],
        ];
        DB::table('menu')->insert($menus);
        
        // Seed Privileges for Admin (Access to everything)
        $adminMenus = DB::table('menu')->get();
        foreach($adminMenus as $menu) {
            DB::table('privileges')->insert([
                'id_level' => 1,
                'id_menu' => $menu->id_menu
            ]);
        }
    }
}
