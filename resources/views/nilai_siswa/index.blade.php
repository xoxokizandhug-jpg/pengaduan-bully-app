@extends('layouts.app')

@section('title','Lihat Nilai')
@section('header_title','Nilai')
@section('header_subtitle','Lihat Nilai (Siswa)')

@section('content')
<div class="card">
  <div class="card-body">
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="mb-2">
      <a href="{{ route('nilai-siswa.cetak') }}" class="btn btn-secondary btn-sm">Cetak Nilai</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped datatable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Ekskul</th>
            <th>Hari</th>
            <th>Status</th>
            <th>Nilai</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rows as $r)
          <tr>
            <td>{{ $r->id_pendaftaran }}</td>
            <td>{{ $r->nama_ekskul }}</td>
            <td>{{ $r->hari }}</td>
            <td>{{ $r->status }}</td>
            <td>{{ $r->nilai_angka ?? '-' }}</td>
            <td>{{ $r->keterangan ?? '-' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  </div>
</div>

@push('scripts')
<script>
  $(function(){
    $('.datatable').DataTable();
  });
</script>
@endpush
@endsection
