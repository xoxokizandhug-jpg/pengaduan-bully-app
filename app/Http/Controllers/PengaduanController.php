<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Pengaduan;
use App\Models\Chat;
use App\Models\Bukti;
use App\Models\PersetujuanWali;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Guru;
use App\Models\Log;
use Carbon\Carbon;

class PengaduanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Pengaduan::with(['siswa.rombel', 'persetujuan']);

        if ($user->role == 'Siswa') {
            $siswa = Siswa::where('id_user', $user->id_user)->first();
            if (!$siswa) {
                return view('pengaduan.index', ['pengaduans' => []])->with('error', 'Data Siswa tidak ditemukan.');
            }
            $query->where('id_siswa', $siswa->id_siswa);
        } elseif ($user->role == 'Guru' || $user->role == 'Wali Kelas') {
            $guru = Guru::where('id_user', $user->id_user)->first();
            if ($guru) {
                // Get all rombel IDs where this guru is Wali Kelas
                $rombelIds = Rombel::where('id_guru', $guru->id_guru)->pluck('id_rombel');
                
                if ($rombelIds->isNotEmpty()) {
                    $query->whereHas('siswa', function($q) use ($rombelIds) {
                        $q->whereIn('id_rombel', $rombelIds);
                    });
                } else {
                     // Guru exists but no rombel assigned
                     session()->flash('error', 'Anda belum terdaftar sebagai Wali Kelas di rombel manapun. Silakan hubungi Admin.');
                     $query->whereRaw('1 = 0');
                }
            } else {
                 // User has Guru role but no Guru profile
                 session()->flash('error', 'Data profil Guru tidak ditemukan.');
                 $query->whereRaw('1 = 0');
            }
        } elseif ($user->role == 'Kesiswaan') {
            $query->where('status', '!=', 'Menunggu Persetujuan');
        } elseif ($user->role == 'Admin') {
            // Show all
        }

        $pengaduans = $query->orderByDesc('created_at')->get();

        return view('pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'file_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $user = Auth::user();
        $siswa = Siswa::where('id_user', $user->id_user)->firstOrFail();

        $pengaduan = Pengaduan::create([
            'id_siswa' => $siswa->id_siswa,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 'Menunggu Persetujuan',
            'tanggal' => now(),
            'created_at' => now(),
        ]);

        // Handle File Upload
        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti'), $filename);

            Bukti::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'file' => 'uploads/bukti/' . $filename,
            'jenis' => $file->getClientOriginalExtension(),
        ]);
        }

        Log::create([
            'id_user' => $user->id_user,
            'activity' => 'Membuat Pengaduan: ' . $request->judul,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with(['siswa.rombel', 'siswa.user', 'chats.user', 'buktis', 'persetujuan'])->findOrFail($id);
        
        $user = Auth::user();
        if ($user->role == 'Siswa') {
             $siswa = Siswa::where('id_user', $user->id_user)->first();
             if ($pengaduan->id_siswa != $siswa->id_siswa) {
                 abort(403);
             }
        } elseif ($user->role == 'Kesiswaan') {
             if ($pengaduan->status == 'Menunggu Persetujuan') {
                 abort(403, 'Laporan belum disetujui oleh Wali Kelas.');
             }
        }
        
        return view('pengaduan.show', compact('pengaduan'));
    }

    public function storeChat(Request $request, $id)
    {
        $request->validate([
            'pesan' => 'required',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $user = Auth::user();
        
        Chat::create([
            'id_pengaduan' => $id,
            'id_user' => $user->id_user,
            'pesan' => $request->pesan,
            'waktu' => now(),
        ]);

        // Update status if Kesiswaan responds
        if ($user->role == 'Kesiswaan' && $pengaduan->status == 'Disetujui Walikelas') {
             $pengaduan->update(['status' => 'Ditindak Kesiswaan']);
        }

        Log::create([
            'id_user' => $user->id_user,
            'activity' => 'Mengirim Pesan pada Pengaduan ID: ' . $id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('pengaduan.show', $id)->with('success', 'Pesan terkirim.');
    }

    public function approve(Request $request, $id)
    {
        $pengaduan = Pengaduan::with('siswa')->findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'Guru') {
             abort(403);
        }

        $guru = Guru::where('id_user', $user->id_user)->first();
        // Double check ownership
        $isWaliKelas = Rombel::where('id_guru', $guru->id_guru)
                             ->where('id_rombel', $pengaduan->siswa->id_rombel)
                             ->exists();

        if (!$isWaliKelas) {
            abort(403, 'Anda bukan Wali Kelas dari siswa ini.');
        }

        $pengaduan->update(['status' => 'Disetujui Walikelas']);

        PersetujuanWali::create([
            'id_pengaduan' => $id,
            'id_guru' => $guru->id_guru,
            'status' => 'Disetujui',
            'catatan' => $request->catatan,
            'tanggal' => now(),
        ]);

        Log::create([
            'id_user' => $user->id_user,
            'activity' => 'Menyetujui Pengaduan ID: ' . $id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('pengaduan.show', $id)->with('success', 'Pengaduan disetujui.');
    }

    public function complete(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' => 'Selesai']);

        Log::create([
            'id_user' => Auth::user()->id_user,
            'activity' => 'Menyelesaikan Pengaduan ID: ' . $id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('pengaduan.show', $id)->with('success', 'Pengaduan ditandai selesai.');
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'file_bukti' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        $file = $request->file('file_bukti');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/bukti'), $filename);

        Bukti::create([
            'id_pengaduan' => $id,
            'file' => 'uploads/bukti/' . $filename,
            'jenis' => $file->getClientOriginalExtension(),
        ]);

        // Update status if Kesiswaan uploads evidence
        if (Auth::user()->role == 'Kesiswaan' && $pengaduan->status == 'Disetujui Walikelas') {
            $pengaduan->update(['status' => 'Ditindak Kesiswaan']);
        }

        Log::create([
            'id_user' => Auth::user()->id_user,
            'activity' => 'Mengupload Bukti pada Pengaduan ID: ' . $id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('pengaduan.show', $id)->with('success', 'Bukti berhasil diunggah.');
    }

    public function laporan(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $pengaduans = Pengaduan::whereYear('tanggal', $tahun)
                               ->whereMonth('tanggal', $bulan)
                               ->get();

        return view('pengaduan.laporan', compact('pengaduans', 'bulan', 'tahun'));
    }
}
