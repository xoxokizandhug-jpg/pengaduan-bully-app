@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Daftar Pengaduan</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Pengaduan</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto">
            @if(Auth::user()->role == 'Siswa')
            <a href="{{ route('pengaduan.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Buat Pengaduan</a>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(isset($error))
             <div class="alert alert-danger">{{ $error }}</div>
        @endif

        <div class="card card-table">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-center mb-0 datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Oleh</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengaduans as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                <td>{{ $item->judul }}</td>
                                <td>
                                    <span class="badge badge-pill 
                                        @if($item->status == 'Menunggu Persetujuan') bg-warning
                                        @elseif($item->status == 'Disetujui Walikelas') bg-info
                                        @elseif($item->status == 'Ditindak Kesiswaan') bg-primary
                                        @elseif($item->status == 'Selesai') bg-success
                                        @else bg-secondary @endif">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>{{ $item->siswa->user->nama ?? 'Siswa' }} ({{ $item->siswa->rombel->nama_kelas ?? '-' }})</td>
                                <td class="text-end">
                                    <div class="actions">
                                        <a href="{{ route('pengaduan.show', $item->id_pengaduan) }}" class="btn btn-sm bg-success-light me-2">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
