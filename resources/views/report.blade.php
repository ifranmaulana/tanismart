<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Transaksi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8fafc;
      font-family: 'Segoe UI', Arial, sans-serif;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .summary-card h5 {
      font-size: 14px;
      color: #555;
      margin-bottom: 6px;
    }
    .summary-card h3 {
      font-size: 20px;
      font-weight: bold;
      color: #007bff;
      margin: 0;
    }
    .btn-secondary {
      border-radius: 8px;
    }
    table {
      font-size: 14px;
    }
  </style>
</head>
<body>
<div class="container py-5">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Laporan Transaksi</h2>
    <a href="{{ url()->previous() }}" class="btn btn-secondary">← Kembali</a>
  </div>

  <!-- Filter -->
  <div class="card mb-4">
    <div class="card-body">
      <form method="GET" class="row g-3">
        <div class="col-md-3">
          <label for="date" class="form-label">Harian</label>
          <input type="date" class="form-control" id="date" name="date" value="{{ request('date') }}">
        </div>
        <div class="col-md-3">
          <label for="month" class="form-label">Bulanan</label>
          <input type="month" class="form-control" id="month" name="month" value="{{ request('month') }}">
        </div>
        <div class="col-md-3 align-self-end">
          <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-3 align-self-end">
          <a href="{{ route('history.report') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Ringkasan -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card text-center summary-card">
        <div class="card-body">
          <h5>Total Transaksi</h5>
          <h3>{{ $summary['total'] ?? 0 }}</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center summary-card">
        <div class="card-body">
          <h5>Total Pemasukan</h5>
          <h3>Rp {{ number_format($summary['income'] ?? 0, 0, ',', '.') }}</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center summary-card">
        <div class="card-body">
          <h5>Pending</h5>
          <h3>{{ $summary['pending'] ?? 0 }}</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center summary-card">
        <div class="card-body">
          <h5>Selesai</h5>
          <h3>{{ $summary['success'] ?? 0 }}</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel -->
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-bold mb-3">Detail Transaksi</h5>
      <table class="table table-bordered table-striped">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>User</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Status Pesanan</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $t)
            <tr>
              <td>{{ $t->id }}</td>
              <td>{{ $t->user_id }}</td>
              <td>{{ $t->product->nama ?? '-' }}</td>
              <td>Rp {{ number_format($t->price, 0, ',', '.') }}</td>
              <td>
                <span class="badge
                  @if($t->status == 'pending') bg-warning
                  @elseif($t->status == 'sedang diproses') bg-info
                  @elseif($t->status == 'siap diambil') bg-primary
                  @elseif($t->status == 'success') bg-success
                  @else bg-secondary @endif">
                  {{ ucfirst($t->status) }}
                </span>
              </td>
              <td>{{ $t->status_pesanan ?? '-' }}</td>
              <td>{{ $t->created_at->format('d M Y') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">Tidak ada data</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
