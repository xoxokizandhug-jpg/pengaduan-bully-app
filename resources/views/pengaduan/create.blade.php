@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Buat Pengaduan Baru</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('pengaduan.index') }}">Pengaduan</a></li>
                <li class="breadcrumb-item active">Buat Baru</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <h5 class="form-title"><span>Detail Pengaduan</span></h5>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Judul Masalah</label>
                                <input type="text" class="form-control" name="judul" required>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Deskripsi Masalah</label>
                                <textarea class="form-control" name="deskripsi" rows="5" required></textarea>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Bukti Tambahan (Opsional)</label>
                                <input type="file" class="form-control" name="file_bukti">
                                <small class="text-muted">Format: JPG, PNG, PDF, DOC. Max: 2MB</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
