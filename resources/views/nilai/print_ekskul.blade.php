<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cetak Nilai per Ekskul</title>
  <style>
    body{ font-family: Arial, sans-serif; padding:20px; }
    table{ width:100%; border-collapse:collapse; margin-top:12px; }
    th,td{ border:1px solid #333; padding:8px; font-size:12px; }
    th{ background:#eee; }
    .meta{ margin-bottom:10px; }
    @media print { button{ display:none; } }
  </style>
</head>
<body>
<button onclick="window.print()">Print</button>

<div class="meta">
  <h3>Rekap Nilai Ekskul</h3>
  <div><b>Ekskul:</b> {{ $ekskul->nama_ekskul }}</div>
  <div><b>Instruktur:</b> {{ $ekskul->nama_instruktur ?? '-' }}</div>
  <div><b>Jam:</b> {{ $ekskul->jam_mulai }} - {{ $ekskul->jam_selesai }}</div>
</div>

<table>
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
  @foreach($rows as $i => $r)
    <tr>
      <td>{{ $i+1 }}</td>
      <td>{{ $r->nama_siswa }}</td>
      <td>{{ $r->username }}</td>
      <td>{{ $r->hari }}</td>
      <td>{{ $r->nilai ?? '-' }}</td>
      <td>{{ $r->keterangan ?? '-' }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
</body>
</html>
