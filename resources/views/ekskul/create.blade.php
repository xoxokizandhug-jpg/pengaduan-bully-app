@extends('layouts.app')

@section('title', 'Tambah Ekskul')
@section('header_title', 'Tambah Ekskul')
@section('header_subtitle', 'Input Data Ekskul')

@section('content')
<div class="row">
  <div class="col-md-8">

    <div class="card">
      <div class="card-body">
        <form action="{{ route('ekskul.store') }}" method="POST">
          @csrf

          <div class="form-group mb-3">
            <label>Nama Ekskul</label>
            <input type="text" name="nama_ekskul" class="form-control @error('nama_ekskul') is-invalid @enderror"
                   value="{{ old('nama_ekskul') }}">
            @error('nama_ekskul') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group mb-3">
            <label>Instruktur</label>
            <select name="id_guru" class="form-control @error('id_guru') is-invalid @enderror">
              <option value="">- Pilih Instruktur -</option>
              @foreach($guru as $g)
                <option value="{{ $g->id_guru }}" {{ old('id_guru') == $g->id_guru ? 'selected' : '' }}>
                  {{ optional($g->user)->nama ?? ('Guru #' . $g->id_guru) }}
                </option>
              @endforeach
            </select>
            @error('id_guru') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          </div>

          <div class="form-group mb-3">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror"
                   value="{{ old('jam_mulai') }}">
            @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="form-group mb-3">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror"
                   value="{{ old('jam_selesai') }}">
            @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a href="{{ route('ekskul.index') }}" class="btn btn-secondary">Kembali</a>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>
@endsection
