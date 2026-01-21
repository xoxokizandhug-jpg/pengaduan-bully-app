<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PrivilegesController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KesiswaanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Privileges
    Route::get('/privileges', [PrivilegesController::class, 'index'])->name('privileges.index');
    Route::post('/privileges', [PrivilegesController::class, 'store'])->name('privileges.store');
    
    // Pengaduan
    Route::resource('pengaduan', PengaduanController::class);
    
    // Additional Pengaduan Actions
    Route::post('/pengaduan/{id}/chat', [PengaduanController::class, 'storeChat'])->name('pengaduan.chat');
    Route::post('/pengaduan/{id}/approve', [PengaduanController::class, 'approve'])->name('pengaduan.approve'); // For Wali Kelas
    Route::post('/pengaduan/{id}/complete', [PengaduanController::class, 'complete'])->name('pengaduan.complete'); // For Kesiswaan
    Route::post('/pengaduan/{id}/bukti', [PengaduanController::class, 'uploadBukti'])->name('pengaduan.bukti'); // For Kesiswaan evidence

    // Laporan
    Route::get('/laporan', [PengaduanController::class, 'laporan'])->name('laporan.index');

    // Logs
    Route::get('/log-all', [LogController::class, 'index'])->name('log.all');
    Route::get('/log', [LogController::class, 'userLog'])->name('log.user');

    // Master Data Routes
    Route::resource('level', LevelController::class);
    Route::resource('menu', MenuController::class);
    Route::resource('user', UserController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('rombel', RombelController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('kesiswaan', KesiswaanController::class);

    // Debug Route (Temporary)
    Route::get('/debug-guru', function() {
        $user = Auth::user();
        if (!$user) return 'Not logged in';
        
        echo "<h1>Debug Guru Access</h1>";
        echo "User ID: " . $user->id_user . "<br>";
        echo "Nama: " . $user->nama . "<br>";
        echo "Role: " . $user->role . "<br>"; // Accessor attribute
        echo "Level ID: " . $user->level . "<br>";
        
        $guru = \App\Models\Guru::where('id_user', $user->id_user)->first();
        if ($guru) {
            echo "Guru ID: " . $guru->id_guru . "<br>";
            
            $rombels = \App\Models\Rombel::where('id_guru', $guru->id_guru)->get();
            echo "<h3>Rombel yang di-handle (" . $rombels->count() . "):</h3>";
            if ($rombels->count() > 0) {
                echo "<ul>";
                foreach ($rombels as $r) {
                    echo "<li>ID Rombel: " . $r->id_rombel . " - " . $r->nama_rombel . "</li>";
                    
                    // Cek siswa di rombel ini
                    $siswaCount = \App\Models\Siswa::where('id_rombel', $r->id_rombel)->count();
                    echo "<ul><li>Jumlah Siswa: $siswaCount</li></ul>";
                }
                echo "</ul>";
                
                $rombelIds = $rombels->pluck('id_rombel');
                $pengaduanCount = \App\Models\Pengaduan::whereHas('siswa', function($q) use ($rombelIds) {
                    $q->whereIn('id_rombel', $rombelIds);
                })->count();
                
                echo "<h3>Total Pengaduan dari Rombel ini: $pengaduanCount</h3>";
                
                // Show actual queries
                // \Illuminate\Support\Facades\DB::enableQueryLog();
                // ... query ...
                // dd(\Illuminate\Support\Facades\DB::getQueryLog());
                
            } else {
                echo "User ini terdaftar sebagai Guru, tapi TIDAK menjadi Wali Kelas di rombel manapun.<br>";
            }
        } else {
            echo "User ini TIDAK terdaftar di tabel Guru.<br>";
        }
        
        // Cek Siswa Example
        echo "<hr><h3>Cek Random Pengaduan</h3>";
        $p = \App\Models\Pengaduan::first();
        if ($p) {
            echo "Pengaduan ID: " . $p->id_pengaduan . "<br>";
            echo "Siswa ID: " . $p->id_siswa . "<br>";
            $s = \App\Models\Siswa::find($p->id_siswa);
            if ($s) {
                echo "Siswa Rombel ID: " . $s->id_rombel . "<br>";
            } else {
                echo "Data siswa pelapor tidak ditemukan.<br>";
            }
        } else {
            echo "Belum ada data pengaduan sama sekali.";
        }
    });
});
