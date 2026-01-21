@extends('layouts.app')

@section('title', 'Dashboard - Ekskul')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Sistem Ekskul')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <div class="alert alert-success mb-0">
          ✅ Berhasil login
          <div class="mt-2">
            Halo, <b>{{ $user->nama ?? $user->username }}</b><br>
            Role: <b>{{ $role }}</b> (Level: {{ $user->level }})
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Ringkasan Data --}}
<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h6 class="mb-2">Total Ekskul</h6>
        <h3 class="mb-0">{{ $totalEkskul }}</h3>
        <small class="text-muted">Data ekskul yang tersedia</small>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h6 class="mb-2">Total Siswa</h6>
        <h3 class="mb-0">{{ $totalSiswa }}</h3>
        <small class="text-muted">Terdaftar di sistem</small>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h6 class="mb-2">Total Guru</h6>
        <h3 class="mb-0">{{ $totalGuru }}</h3>
        <small class="text-muted">Termasuk instruktur / walikelas</small>
      </div>
    </div>
  </div>
</div>

{{-- Info Sistem sesuai NOTE --}}
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <h5 class="mb-2">Info Sistem</h5>
        <ul class="mb-0">
          <li>Ekskul berjalan <b>Senin–Jumat</b> setelah jam pulang sekolah.</li>
          <li>Setiap siswa boleh memilih maksimal <b>{{ $maksEkskul }}</b> ekskul.</li>
          <li>Hak akses:
            <b>Siswa</b> (lihat absen/nilai/cetak/daftar),
            <b>Instruktur</b> (absen/input nilai/setujui),
            <b>Admin</b> (semua),
            <b>Wali Kelas</b> (lihat ekskul siswa + input kelas/jurusan/rombel).
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

{{-- Jadwal Hari Ini --}}
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <h5 class="mb-1">Jadwal Ekskul Hari Ini</h5>
            <small class="text-muted">Hari: <b>{{ ucfirst($hari) }}</b></small>
          </div>
          <div>
            <a href="{{ route('ekskul.index') }}" class="btn btn-primary btn-sm">Lihat Data Ekskul</a>
          </div>
        </div>

        <div class="table-responsive mt-3">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>Ekskul</th>
                <th>Instruktur</th>
                <th>Jam</th>
                <th>Status Jadwal</th>
              </tr>
            </thead>
            <tbody>
              @forelse($jadwalHariIni as $j)
                <tr>
                  <td>{{ $j->nama_ekskul }}</td>
                  <td>{{ $j->nama_instruktur }}</td>
                  <td>{{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }}</td>
                  <td>
                    @if((int)$j->aktif === 1)
                      <span class="badge bg-success">Aktif</span>
                    @else
                      <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">Belum ada jadwal untuk hari ini.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
