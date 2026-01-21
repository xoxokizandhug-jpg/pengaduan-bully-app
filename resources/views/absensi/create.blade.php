@extends('layouts.app')

@section('title', 'Input Absensi')
@section('header_title', 'Input Absensi')
@section('header_subtitle', 'Tambah data absensi')

@section('content')
<div class="row">
  <div class="col-lg-8">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">
          {{ $p->nama_siswa }} - {{ $p->nama_ekskul }} ({{ strtoupper($p->hari) }})
        </h5>
      </div>

      <div class="card-body">
        <form method="POST" action="{{ route('absensi.store', $p->id_pendaftaran) }}">
          @csrf

          <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', date('Y-m-d')) }}">
            @error('tanggal')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <select name="keterangan" class="form-control @error('keterangan') is-invalid @enderror">
              @php
                $opsi = ['hadir','izin','sakit','alpa'];
                $old = old('keterangan', 'hadir');
              @endphp
              @foreach($opsi as $o)
                <option value="{{ $o }}" {{ $old === $o ? 'selected' : '' }}>{{ strtoupper($o) }}</option>
              @endforeach
            </select>
            @error('keterangan')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <button class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan Absensi
          </button>
          <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header">
        <h6 class="mb-0">Riwayat Absensi Siswa Ini</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($list as $i => $a)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $a->tanggal }}</td>
                <td>{{ $a->keterangan }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="text-center text-muted">Belum ada absensi</td>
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
