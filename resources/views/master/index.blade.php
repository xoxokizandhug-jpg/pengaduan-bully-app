@extends('layouts.app')

@section('title', 'Data Master - ' . strtoupper($table))
@section('header_title', 'Data Master')
@section('header_subtitle', 'Tabel: ' . strtoupper($table))

@section('content')
<div class="row">
  <div class="col-12">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Tabel: {{ strtoupper($table) }}</h5>
        <a href="{{ route('master.create', $table) }}" class="btn btn-primary">
          + Tambah Data
        </a>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="table-light">
              <tr>
                @foreach($meta['columns'] as $c)
                  <th>{{ $c->Field }}</th>
                @endforeach
                <th style="width:160px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rows as $r)
                <tr>
                  @foreach($meta['columns'] as $c)
                    @php $val = $r->{$c->Field} ?? null; @endphp
                    <td style="max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                      {{ is_null($val) ? '-' : $val }}
                    </td>
                  @endforeach
                  <td>
                    <a href="{{ route('master.edit', [$table, $r->{$pk}]) }}" class="btn btn-sm btn-warning">
                      Edit
                    </a>
                    <form action="{{ route('master.destroy', [$table, $r->{$pk}]) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus data ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="{{ count($meta['columns']) + 1 }}" class="text-center">
                    Belum ada data.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $rows->links() }}
        </div>

      </div>
    </div>

  </div>
</div>
@endsection
