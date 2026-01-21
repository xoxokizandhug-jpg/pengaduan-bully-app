@extends('layouts.app')

@section('title', 'Daftar Ekskul')
@section('header_title', 'Daftar Ekskul')
@section('header_subtitle', 'Siswa memilih jadwal (aktif)')

@section('content')
<div class="row">
  <div class="col-lg-8">

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Form Pendaftaran</h5>
      </div>

      <div class="card-body">
        <form method="POST" action="{{ route('pendaftaran.store') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label">Pilih Jadwal (aktif)</label>
            <select name="id_jadwal" class="form-control @error('id_jadwal') is-invalid @enderror">
              <option value="">-- pilih --</option>
              @foreach($jadwal as $j)
                <option value="{{ $j->id_jadwal }}" {{ old('id_jadwal') == $j->id_jadwal ? 'selected' : '' }}>
                  {{ strtoupper($j->hari) }} - {{ $j->nama_ekskul }}
                  ({{ $j->jam_mulai }}-{{ $j->jam_selesai }})
                  - Instruktur: {{ $j->nama_instruktur ?? '-' }}
                </option>
              @endforeach
            </select>
            @error('id_jadwal')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <button class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan Pendaftaran
          </button>
          <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>

  </div>
</div>
@endsection
