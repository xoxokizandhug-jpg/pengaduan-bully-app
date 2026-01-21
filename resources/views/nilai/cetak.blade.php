@extends('layouts.app')

@section('title','Cetak Nilai')
@section('header_title','Nilai')
@section('header_subtitle','Cetak Nilai per Ekskul')

@section('content')
<div class="card">
  <div class="card-body">

    <form class="row g-2 mb-3" method="GET" action="{{ route('nilai.cetak') }}">
      <div class="col-md-6">
        <label class="form-label">Pilih Ekskul</label>
        <select name="ekskul" class="form-control" required>
          <option value="">-- pilih --</option>
          @foreach($ekskulList as $e)
            <option value="{{ $e->id_ekskul }}" @selected((int)$ekskulId === (int)$e->id_ekskul)>
              {{ $e->nama_ekskul }}{{ $e->nama_instruktur ? ' - '.$e->nama_instruktur : '' }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Tampilkan</button>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="button" onclick="window.print()" class="btn btn-secondary w-100">Print</button>
      </div>
    </form>

    @if($ekskulId > 0)
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Siswa</th>
              <th>Username</th>
              <th>Hari</th>
              <th>Nilai</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $i => $r)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $r->nama_siswa }}</td>
                <td>{{ $r->username_siswa }}</td>
                <td>{{ $r->hari }}</td>
                <td>{{ $r->nilai_angka }}</td>
                <td>{{ $r->keterangan }}</td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center">Belum ada nilai.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    @endif

  </div>
</div>
@endsection
