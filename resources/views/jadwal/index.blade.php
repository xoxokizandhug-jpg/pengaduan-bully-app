@extends('layouts.app')
@section('title','Jadwal Ekskul')
@section('header_title','Jadwal Ekskul')
@section('header_subtitle','Admin')

@section('content')
<div class="card">
  <div class="card-body">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Data Jadwal</h5>
      <a href="{{ route('jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Ekskul</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Aktif</th>
            <th width="160">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rows as $i => $r)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $r->ekskul?->nama_ekskul }}</td>
            <td>{{ $r->hari }}</td>
            <td>{{ $r->ekskul?->jam_mulai }} - {{ $r->ekskul?->jam_selesai }}</td>
            <td>{!! $r->aktif ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
            <td>
              <a href="{{ route('jadwal.edit',$r->id_jadwal) }}" class="btn btn-sm btn-warning">Edit</a>
              <form action="{{ route('jadwal.destroy',$r->id_jadwal) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
          @if($rows->count()===0)
            <tr><td colspan="6" class="text-center">Belum ada jadwal.</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
