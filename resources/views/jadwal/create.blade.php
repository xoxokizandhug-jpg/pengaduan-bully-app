@extends('layouts.app')
@section('title','Tambah Jadwal')
@section('header_title','Tambah Jadwal')
@section('header_subtitle','Admin')

@section('content')
<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('jadwal.store') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">Ekskul</label>
        <select name="id_ekskul" class="form-control" required>
          <option value="">-- pilih ekskul --</option>
          @foreach($ekskul as $e)
            <option value="{{ $e->id_ekskul }}">{{ $e->nama_ekskul }} ({{ $e->jam_mulai }}-{{ $e->jam_selesai }})</option>
          @endforeach
        </select>
        @error('id_ekskul')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Hari</label>
        <select name="hari" class="form-control" required>
          <option value="">-- pilih hari --</option>
          @foreach($hariList as $h)
            <option value="{{ $h }}">{{ $h }}</option>
          @endforeach
        </select>
        @error('hari')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif">
        <label class="form-check-label" for="aktif">Aktif</label>
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
