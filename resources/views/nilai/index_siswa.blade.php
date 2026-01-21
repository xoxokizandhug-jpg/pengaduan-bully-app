@extends('layouts.app')

@section('title','Nilai Saya')
@section('header_title','Nilai')
@section('header_subtitle','Lihat Nilai & Cetak')

@section('content')
<div class="card">
  <div class="card-body">

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Nilai Saya</h5>
      <a class="btn btn-primary" href="{{ route('nilai.print.saya') }}" target="_blank">Cetak Nilai</a>
    </div>

    <div class="table-responsive">
      <table class="table table-striped datatable">
        <thead>
        <tr>
          <th>#</th>
          <th>Ekskul</th>
          <th>Hari</th>
          <th>Jam</th>
          <th>Status</th>
          <th>Nilai</th>
          <th>Keterangan</th>
        </tr>
        </thead>
        <tbody>
        @foreach($rows as $i => $r)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $r->nama_ekskul }}</td>
            <td>{{ $r->hari }}</td>
            <td>{{ $r->jam_mulai }} - {{ $r->jam_selesai }}</td>
            <td>{{ $r->status }}</td>
            <td>{{ $r->nilai ?? '-' }}</td>
            <td>{{ $r->keterangan ?? '-' }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>

  </div>
</div>
@endsection
