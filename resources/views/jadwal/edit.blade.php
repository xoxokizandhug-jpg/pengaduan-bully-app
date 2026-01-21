@extends('layouts.app')
@section('title','Edit Jadwal')
@section('header_title','Edit Jadwal')
@section('header_subtitle','Admin')

@section('content')
<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('jadwal.update',$row->id_jadwal) }}">
      @csrf @method('PUT')

      <div class="mb-3">
        <label class="form-label">Ekskul</label>
        <select name="id_ekskul" class="form-control" required>
          @foreach($ekskul as $e)
            <option value="{{ $e->id_ekskul }}" @selected($row->id_ekskul==$e->id_ekskul)>
              {{ $e->nama_ekskul }} ({{ $e->jam_mulai }}-{{ $e->jam_selesai }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Hari</label>
        <select name="hari" class="form-control" required>
          @foreach($hariList as $h)
            <option value="{{ $h }}" @selected($row->hari==$h)>{{ $h }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif" @checked($row->aktif==1)>
        <label class="form-check-label" for="aktif">Aktif</label>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
