@extends('layouts.app')

@section('title','Lihat Absensi')
@section('header_title','Absensi')
@section('header_subtitle','Lihat Absensi (Siswa)')

@section('content')
<div class="card">
  <div class="card-body">
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="table-responsive">
      <table class="table table-bordered table-striped datatable">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Ekskul</th>
            <th>Hari</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $i => $r)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $r->tanggal }}</td>
            <td>{{ $r->nama_ekskul }}</td>
            <td>{{ $r->hari }}</td>
            <td>{{ $r->keterangan }}</td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center">Belum ada absensi.</td></tr>
          @endforelse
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
