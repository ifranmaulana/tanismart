@extends('layouts.home')

@section('content')
<div class="container pt-5 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Transaksi</h2>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Informasi Transaksi</h5>
            <table class="table">
                <tr>
                    <th>ID Transaksi</th>
                    <td>{{ $transaction->id }}</td>
                </tr>
                <tr>
                    <th>User ID</th>
                    <td>{{ $transaction->user_id }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($transaction->price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Status Transaksi</th>
                    <td>
                        <span class="badge 
                            @if($transaction->status == 'pending') bg-warning 
                            @elseif($transaction->status == 'success') bg-success 
                            @else bg-danger @endif">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Status Pesanan</th>
                    <td>
                        @if($transaction->status_pesanan == 'sedang diproses')
                            <span class="badge bg-secondary">Sedang diproses</span>
                        @elseif($transaction->status_pesanan == 'siap diambil')
                            <span class="badge bg-info">Siap diambil</span>
                        @else
                            <span class="badge bg-danger">Dibatalkan</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Metode Pembayaran</th>
                    <td>{{ $transaction->payment_method ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>

    @if($product)
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Produk</h5>
            <div class="row">
                <div class="col-md-4">
                    <img src="{{ asset('uploads/' . $product->gambar) }}" alt="{{ $product->nama }}" class="img-fluid rounded">
                </div>
                <div class="col-md-8">
                    <h4>{{ $product->nama }}</h4>
                    <p>{{ $product->deskripsi }}</p>
                </div>
            </div>
        </div>
    </div>
    @else
        <div class="alert alert-warning">Produk tidak ditemukan.</div>
    @endif
</div>
@endsection
