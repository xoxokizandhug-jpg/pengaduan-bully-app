@extends('layouts.app')

@section('title','Lihat Nilai')
@section('header_title','Nilai')
@section('header_subtitle','Lihat Nilai (Siswa)')

@section('content')
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cetak Nilai Saya</title>
  <style>
    body{ font-family: Arial, sans-serif; padding:20px; }
    table{ width:100%; border-collapse:collapse; margin-top:12px; }
    th,td{ border:1px solid #333; padding:8px; font-size:12px; }
    th{ background:#eee; }
    @media print { button{ display:none; } }
  </style>
</head>
<body>
<button onclick="window.print()">Print</button>

<h3>Nilai Siswa</h3>
<div><b>Nama:</b> {{ $user->nama }}</div>
<div><b>Username:</b> {{ $user->username }}</div>

<table>
  <thead>
    <tr>
      <th>No</th>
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

  @push('scripts')
<script>
  $(function(){
    $('.datatable').DataTable();
  });
</script>
@endpush
@endsection

  </tbody>
</table>

</body>
</html>
