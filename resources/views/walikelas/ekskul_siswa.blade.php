@extends('layouts.app')

@section('title', 'Lihat Ekskul Siswa')
@section('header_title', 'Lihat Ekskul Siswa')
@section('header_subtitle', 'Guru / Wali Kelas')

@section('content')
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card">
    <div class="card-body">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h5 class="mb-1">Ekskul yang Dipilih Siswa</h5>
          <small class="text-muted">Pilih rombel untuk melihat daftar siswa & ekskul yang disetujui.</small>
        </div>
      </div>

      <form method="GET" action="{{ route('walikelas.ekskul_siswa') }}" class="row g-2 mb-3">
        <div class="col-md-6">
          <select name="rombel" class="form-control">
            <option value="0">-- Pilih Rombel --</option>
            @foreach($rombels as $r)
              @php
                $label = trim(($r->nama_kelas ?? '').' '.($r->nama_jurusan ?? '').' - '.($r->nama_rombel ?? ''));
              @endphp
              <option value="{{ $r->id_rombel }}" {{ (int)$rombelId === (int)$r->id_rombel ? 'selected' : '' }}>
                {{ $label }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <button class="btn btn-primary">Tampilkan</button>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped datatable">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama Siswa</th>
              <th>NIS</th>
              <th>Kelas / Jurusan</th>
              <th>Rombel</th>
              <th>Ekskul Disetujui</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $i => $row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->nama_siswa }}</td>
                <td>{{ $row->nis }}</td>
                <td>{{ trim(($row->nama_kelas ?? '').' / '.($row->nama_jurusan ?? '')) }}</td>
                <td>{{ $row->nama_rombel }}</td>
                <td>{{ $row->ekskul_diikuti ?: '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted">
                  @if((int)$rombelId === 0)
                    Pilih rombel dulu.
                  @else
                    Belum ada data siswa / belum ada ekskul yang disetujui.
                  @endif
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
  // kalau template kamu sudah auto init datatable, ini boleh kosong
  // kalau belum, uncomment ini:
  // $(function(){ $('.datatable').DataTable(); });
</script>
@endpush
