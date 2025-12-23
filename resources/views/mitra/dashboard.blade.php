@extends('layouts.mitra')
@section('content')
    <div class="container">
        <h1>Dashboard Mitra</h1>
        <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>

        <div class="row mt-4">
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="dashboard-card text-center p-4 shadow-sm">
                    <i class="fas fa-box-open dashboard-icon mb-2" style="font-size: 2rem;"></i>
                    <h3>Produk</h3>
                    <p>Kelola produk-produk pertanian.</p>
                    <a href="{{ url('mitra/produk') }}" class="btn btn-hijau">Kelola Produk</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="dashboard-card text-center p-4 shadow-sm">
                    <i style="color:rgb(224, 153, 20)" class="fas fa-box-open dashboard-icon mb-2" style="font-size: 2rem;"></i>
                    <h3 style="color:rgb(224, 153, 20)">Pesanan Ready</h3>
                    <p style="color:rgb(224, 153, 20)">Kelola produk-produk pertanian.</p>
                    <a style="background-color:rgb(224, 153, 20); border:none" href="{{ route('history.update') }}" class="btn btn-hijau">Siapkan Pesanan</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
    <div class="col-12">
        <iframe src="{{ route('history.report') }}" 
                style="width:100%; height:600px; border:none; border-radius:8px; overflow:hidden;">
        </iframe>
    </div>
</div>

@endsection
