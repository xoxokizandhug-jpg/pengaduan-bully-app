@extends('layouts.app')

@section('title', 'Lihat Ekskul Siswa')
@section('header_title', 'Lihat Ekskul Siswa')
@section('header_subtitle', 'Wali Kelas / Admin')

@section('content')

@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h5 class="mb-0">Data Ekskul per Siswa</h5>
        <small class="text-muted">Pilih rombel untuk melihat siswa & ekskul yang disetujui</small>
      </div>
    </div>

    <form method="GET" action="{{ route('lihat-ekskul-siswa.index') }}" class="row g-2 mb-3">
      <div class="col-md-6">
        <label class="form-label">Rombel</label>
        <select name="rombel" class="form-control" required>
          <option value="">-- Pilih Rombel --</option>
          @foreach($rombels as $r)
            <option value="{{ $r->id_rombel }}" {{ (int)$rombelId === (int)$r->id_rombel ? 'selected' : '' }}>
              {{ $r->nama_kelas ?? '-' }} - {{ $r->nama_jurusan ?? '-' }} - {{ $r->nama_rombel }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary">Tampilkan</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered datatable">
        <thead>
          <tr>
            <th width="60">#</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Username</th>
            <th>Rombel</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Ekskul (Disetujui)</th>
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $i => $row)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $row->nis }}</td>
              <td>{{ $row->nama_siswa }}</td>
              <td>{{ $row->username }}</td>
              <td>{{ $row->rombel }}</td>
              <td>{{ $row->kelas ?? '-' }}</td>
              <td>{{ $row->jurusan ?? '-' }}</td>
              <td>
                @if(count($row->ekskul) === 0)
                  <span class="text-muted">Belum ada ekskul disetujui</span>
                @else
                  <ul class="mb-0 ps-3">
                    @foreach($row->ekskul as $e)
                      <li>{{ $e }}</li>
                    @endforeach
                  </ul>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted">
                Pilih rombel dulu untuk menampilkan data.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</div>

@endsection

@push('scripts')
<script>
  $(function(){
    if ($.fn.DataTable) {
      $('.datatable').DataTable();
    }
  });
</script>
@endpush
