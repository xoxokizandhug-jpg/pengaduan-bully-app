@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Detail Pengaduan</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('pengaduan.index') }}">Pengaduan</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ $pengaduan->judul }}</h4>
                <div class="card-text">
                    <span class="badge badge-pill 
                        @if($pengaduan->status == 'Menunggu Persetujuan') bg-warning
                        @elseif($pengaduan->status == 'Disetujui Walikelas') bg-info
                        @elseif($pengaduan->status == 'Ditindak Kesiswaan') bg-primary
                        @elseif($pengaduan->status == 'Selesai') bg-success
                        @else bg-secondary @endif">
                        {{ $pengaduan->status }}
                    </span>
                    <small class="text-muted ms-2">{{ \Carbon\Carbon::parse($pengaduan->tanggal)->format('d M Y H:i') }}</small>
                    <span class="ms-2">Oleh: <strong>{{ $pengaduan->siswa->user->nama ?? 'Siswa' }}</strong> ({{ $pengaduan->siswa->rombel->nama_kelas ?? '-' }})</span>
                </div>
            </div>
            <div class="card-body">
                <p>{{ $pengaduan->deskripsi }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Approval Section for Wali Kelas -->
@if(Auth::user()->role == 'Guru' && $pengaduan->status == 'Menunggu Persetujuan')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Persetujuan Wali Kelas</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('pengaduan.approve', $pengaduan->id_pengaduan) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Catatan (Opsional)</label>
                        <textarea class="form-control" name="catatan" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Setujui Pengaduan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Approval Info (if approved) -->
@if($pengaduan->persetujuan)
<div class="alert alert-info">
    <strong>Disetujui oleh Wali Kelas</strong> pada {{ \Carbon\Carbon::parse($pengaduan->persetujuan->tanggal)->format('d M Y H:i') }}
    @if($pengaduan->persetujuan->catatan)
    <br>Catatan: {{ $pengaduan->persetujuan->catatan }}
    @endif
</div>
@endif

<div class="row">
    <!-- Chat Section -->
    <div class="col-md-8">
        <div class="card chat-card">
            <div class="card-header">
                <h4 class="card-title">Diskusi / Feedback</h4>
            </div>
            <div class="card-body">
                <div class="chat-box" style="max-height: 400px; overflow-y: auto; padding: 10px;">
                    @forelse($pengaduan->chats as $chat)
                        <div class="chat-message mb-3 {{ $chat->id_user == Auth::user()->id_user ? 'text-end' : '' }}">
                            <div class="chat-content p-2 rounded {{ $chat->id_user == Auth::user()->id_user ? 'bg-primary text-white' : 'bg-light' }}" style="display: inline-block; max-width: 80%;">
                                <small class="d-block {{ $chat->id_user == Auth::user()->id_user ? 'text-light' : 'text-muted' }}">
                                    {{ $chat->user->nama ?? 'User' }} - {{ \Carbon\Carbon::parse($chat->waktu)->format('d M H:i') }}
                                </small>
                                <span>{{ $chat->pesan }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">Belum ada diskusi.</p>
                    @endforelse
                </div>
            </div>
            <div class="card-footer">
                @if($pengaduan->status != 'Menunggu Persetujuan' && $pengaduan->status != 'Selesai')
                <form action="{{ route('pengaduan.chat', $pengaduan->id_pengaduan) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="pesan" class="form-control" placeholder="Tulis pesan..." required>
                        <button class="btn btn-primary" type="submit">Kirim</button>
                    </div>
                </form>
                @else
                    @if($pengaduan->status == 'Menunggu Persetujuan')
                        <p class="text-muted text-center">Chat tersedia setelah disetujui Wali Kelas.</p>
                    @else
                        <p class="text-muted text-center">Pengaduan telah selesai.</p>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Evidence & Actions Section -->
    <div class="col-md-4">
        <!-- Evidence List -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Bukti Tambahan</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($pengaduan->buktis as $bukti)
                        <li class="list-group-item">
                            <a href="{{ asset($bukti->file) }}" target="_blank">
                                <i class="fas fa-file"></i> Bukti {{ $loop->iteration }} ({{ $bukti->jenis }})
                            </a>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Tidak ada bukti tambahan.</li>
                    @endforelse
                </ul>

                @if(Auth::user()->role == 'Kesiswaan' && $pengaduan->status != 'Selesai')
                <hr>
                <form action="{{ route('pengaduan.bukti', $pengaduan->id_pengaduan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Upload Bukti</label>
                        <input type="file" name="file_bukti" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-secondary w-100">Upload</button>
                </form>
                @endif
            </div>
        </div>

        <!-- Completion Action -->
        @if(Auth::user()->role == 'Kesiswaan' && $pengaduan->status != 'Selesai')
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pengaduan.complete', $pengaduan->id_pengaduan) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success w-100" onclick="return confirm('Apakah masalah ini sudah selesai?')">
                        <i class="fas fa-check"></i> Tandai Selesai
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
