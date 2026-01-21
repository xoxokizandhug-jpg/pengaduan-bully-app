@extends('layouts.app')

@section('title', 'Pendaftaran Ekskul')
@section('header_title', 'Pendaftaran Ekskul')
@section('header_subtitle', 'Daftar / Approve / Tolak')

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
        <h5 class="mb-0">Data Pendaftaran</h5>

        @if($mode === 'siswa')
          <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Daftar Ekskul
          </a>
        @endif
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped" id="datatable">
            <thead>
              <tr>
                <th>#</th>
                @if($mode !== 'siswa')
                  <th>Siswa</th>
                @endif
                <th>Ekskul</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Status</th>
                <th>Disetujui Oleh</th>
                @if($mode !== 'siswa')
                  <th>Aksi</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @foreach($rows as $i => $r)
              <tr>
                <td>{{ $i+1 }}</td>

                @if($mode !== 'siswa')
                  <td>
                    <b>{{ $r->nama_siswa }}</b><br>
                    <small>{{ $r->username_siswa }}</small>
                  </td>
                @endif

                <td>{{ $r->nama_ekskul }}</td>
                <td>{{ $r->hari }}</td>
                <td>{{ $r->jam_mulai }} - {{ $r->jam_selesai }}</td>
                <td>
                  @if($r->status === 'menunggu')
                    <span class="badge bg-warning">Menunggu</span>
                  @elseif($r->status === 'disetujui')
                    <span class="badge bg-success">Disetujui</span>
                  @else
                    <span class="badge bg-danger">Ditolak</span>
                  @endif
                </td>
                <td>{{ $r->disetujui_oleh_nama ?? '-' }}</td>

                @if($mode !== 'siswa')
                <td>
                  @if($r->status === 'menunggu')
                    <form action="{{ route('pendaftaran.approve', $r->id_pendaftaran) }}" method="POST" class="d-inline">
                      @csrf
                      <button class="btn btn-success btn-sm" onclick="return confirm('Setujui pendaftaran ini?')">
                        <i class="fas fa-check"></i> Approve
                      </button>
                    </form>

                    <form action="{{ route('pendaftaran.reject', $r->id_pendaftaran) }}" method="POST" class="d-inline">
                      @csrf
                      <button class="btn btn-danger btn-sm" onclick="return confirm('Tolak pendaftaran ini?')">
                        <i class="fas fa-times"></i> Tolak
                      </button>
                    </form>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                @endif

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
    if ($('#datatable').length) {
      $('#datatable').DataTable();
    }
  })
</script>
@endpush
