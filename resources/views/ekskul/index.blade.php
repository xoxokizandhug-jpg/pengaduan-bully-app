@extends('layouts.app')

@section('title', 'Data Ekskul')
@section('header_title', 'Data Ekskul')
@section('header_subtitle', 'Kelola Ekskul & Instruktur')

@section('content')
<div class="row">
  <div class="col-md-12">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Daftar Ekskul</h5>
          <a href="{{ route('ekskul.create') }}" class="btn btn-primary">
            + Tambah Ekskul
          </a>
        </div>

        <div class="table-responsive">
          <table class="table table-striped datatable">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama Ekskul</th>
                <th>Instruktur</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th width="160">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($ekskul as $i => $e)
                <tr>
                  <td>{{ $i+1 }}</td>
                  <td>{{ $e->nama_ekskul }}</td>
                  <td>{{ optional(optional($e->guru)->user)->nama ?? '-' }}</td>
                  <td>{{ $e->jam_mulai }}</td>
                  <td>{{ $e->jam_selesai }}</td>
                  <td>
                    <a href="{{ route('ekskul.edit', $e->id_ekskul) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('ekskul.destroy', $e->id_ekskul) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus ekskul ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center">Belum ada data ekskul.</td>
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
