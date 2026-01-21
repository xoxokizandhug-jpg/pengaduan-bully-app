@extends('layouts.app')

@section('header_title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-xl-6 col-sm-6 col-12">
        <div class="card">
            <div class="card-body">
                <div class="dash-widget-header">
                    <span class="dash-widget-icon bg-primary">
                        <i class="fas fa-file-text text-white"></i>
                    </span>
                    <div class="dash-count">
                        <div class="dash-title">Laporan Bulan Ini</div>
                        <div class="dash-counts">
                            <p>{{ $countThisMonth ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-sm-6 col-12">
        <div class="card">
            <div class="card-body">
                <div class="dash-widget-header">
                    <span class="dash-widget-icon bg-success">
                        <i class="fas fa-history text-white"></i>
                    </span>
                    <div class="dash-count">
                        <div class="dash-title">Laporan Bulan Lalu</div>
                        <div class="dash-counts">
                            <p>{{ $countLastMonth ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5>Selamat Datang, {{ Auth::user()->nama }}!</h5>
                <p>Anda login sebagai <strong>{{ Auth::user()->role }}</strong>.</p>
            </div>
        </div>
    </div>
</div>
@endsection
