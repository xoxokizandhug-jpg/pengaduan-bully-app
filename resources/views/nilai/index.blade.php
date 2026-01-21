@extends('layouts.app')

@section('title','Input Nilai')
@section('header_title','Nilai')
@section('header_subtitle','Input Nilai (Admin/Instruktur)')

@section('content')
<div class="card">
  <div class="card-body">

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="table-responsive">
      <table class="table table-bordered table-striped datatable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Siswa</th>
            <th>Ekskul</th>
            <th>Hari</th>
            <th>Status</th>
            <th>Nilai</th>
            <th>Keterangan</th>
            <th>Simpan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rows as $r)
          <tr>
            <td>{{ $r->id_pendaftaran }}</td>
            <td>{{ $r->nama_siswa }} ({{ $r->username_siswa }})</td>
            <td>{{ $r->nama_ekskul }}</td>
            <td>{{ $r->hari }}</td>
            <td>{{ $r->status }}</td>
            <td style="width:140px;">
              <form method="POST" action="{{ route('nilai.store') }}">
                @csrf
                <input type="hidden" name="id_pendaftaran" value="{{ $r->id_pendaftaran }}">
                <input type="number" name="nilai_angka" class="form-control" min="0" max="100" value="{{ $r->nilai_angka ?? '' }}" required>
            </td>
            <td style="width:220px;">
                <input type="text" name="keterangan" class="form-control" value="{{ $r->keterangan ?? '' }}" placeholder="Opsional">
            </td>
            <td style="width:120px;">
                <button class="btn btn-primary btn-sm w-100">Simpan</button>
              </form>
            </td>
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
