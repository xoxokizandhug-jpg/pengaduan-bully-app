@extends('layouts.app')

@section('title', 'Absensi')
@section('header_title', 'Absensi')
@section('header_subtitle', 'Admin/Instruktur')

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
      <div class="card-header">
        <h5 class="mb-0">Pendaftaran Disetujui (Pilih untuk input absensi)</h5>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped" id="datatable1">
            <thead>
              <tr>
                <th>#</th>
                <th>Siswa</th>
                <th>Ekskul</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pendaftaran as $i => $p)
              <tr>
                <td>{{ $i+1 }}</td>
                <td><b>{{ $p->nama_siswa }}</b><br><small>{{ $p->username_siswa }}</small></td>
                <td>{{ $p->nama_ekskul }}</td>
                <td>{{ $p->hari }}</td>
                <td>{{ $p->jam_mulai }} - {{ $p->jam_selesai }}</td>
                <td>
                  <a class="btn btn-primary btn-sm" href="{{ route('absensi.create', $p->id_pendaftaran) }}">
                    <i class="fas fa-plus"></i> Input Absensi
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header">
        <h5 class="mb-0">Riwayat Absensi Terakhir</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped" id="datatable2">
            <thead>
              <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Ekskul</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($absensi as $i => $a)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $a->tanggal }}</td>
                <td>{{ $a->nama_siswa }}</td>
                <td>{{ $a->nama_ekskul }}</td>
                <td>{{ $a->keterangan }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
  $(function(){
    if ($('#datatable1').length) $('#datatable1').DataTable();
    if ($('#datatable2').length) $('#datatable2').DataTable();
  })
</script>
@endpush
