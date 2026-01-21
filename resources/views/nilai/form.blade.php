@extends('layouts.app')

@section('title','Input Nilai')
@section('header_title','Input Nilai')
@section('header_subtitle','Instruktur/Admin')

@section('content')
<div class="card">
  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <div class="mb-3">
      <div><b>Siswa:</b> {{ $p->nama_siswa }}</div>
      <div><b>Ekskul:</b> {{ $p->nama_ekskul }} ({{ $p->hari }})</div>
      <div><b>Jam:</b> {{ $p->jam_mulai }} - {{ $p->jam_selesai }}</div>
    </div>

    <form method="POST" action="{{ route('nilai.store', $p->id_pendaftaran) }}">
      @csrf

      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Nilai (0-100)</label>
          <input type="number" min="0" max="100" name="nilai"
                 class="form-control"
                 value="{{ old('nilai', $p->nilai ?? '') }}" required>
        </div>
        <div class="col-md-8 mb-3">
          <label class="form-label">Keterangan</label>
          <input type="text" name="keterangan" class="form-control"
                 value="{{ old('keterangan', $p->keterangan ?? '') }}"
                 placeholder="Optional">
        </div>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="{{ route('nilai.index') }}">Kembali</a>
      </div>
    </form>
  </div>
</div>
@endsection
