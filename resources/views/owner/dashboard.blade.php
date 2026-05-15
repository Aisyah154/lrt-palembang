<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pemilik - LRT Palembang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { height: 100vh; background: #003366; color: white; position: fixed; width: 250px; padding: 20px; }
        .main { margin-left: 260px; padding: 30px; background: #f8f9fa; min-height: 100vh; }
        .card-box { border-radius: 15px; border: none; transition: 0.3s; }
        .nav-link { color: #ccc; }
        .nav-link.active { color: white; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4 p-2 bg-white rounded shadow-sm">
        <!-- Logo diletakkan di background putih agar warnanya (biru & oranye) muncul jelas -->
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" width="100">
    </div>
    <h5 class="text-center mb-4 fw-bold">PEMILIK</h5>
    <hr>    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="/owner/dashboard" class="nav-link active">
                <i class="fa fa-home me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="/owner/laporan" class="nav-link">
                <i class="fa fa-file-invoice me-2"></i> Laporan Penjualan
            </a>
        </li>
        <li class="nav-item mt-4">
            <a href="/logout" class="nav-link text-danger">
                <i class="fa fa-sign-out-alt me-2"></i> Keluar
            </a>
        </li>
    </ul>
</div>

<div class="main">
    <h3>Halo, {{ auth()->user()->name }}!</h3>
    <p class="text-muted">Ringkasan Penjualan Tiket LRT Palembang</p>
    <div class="row mt-4">
    <div class="col-md-4">
        <div class="card card-box bg-white p-4 shadow-sm border-start border-primary border-4">
            <small class="text-muted fw-bold">Total Pendapatan</small>
            <h2 class="text-primary fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-box bg-white p-4 shadow-sm border-start border-success border-4">
            <small class="text-muted fw-bold">Tiket Terjual</small>
            <h2 class="text-success fw-bold">{{ $totalTiket }} <small style="font-size: 16px;">Tiket</small></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-box bg-white p-4 shadow-sm border-start border-primary border-4">
            <small class="text-muted fw-bold">Laba Rugi</small>
            <h2 class="text-primary fw-bold">Rp {{ number_format($totalPendapatan * 0.9, 0, ',', '.') }}</h2>
        </div>
    </div>
</div>
    <div class="card mt-4 border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Penjualan per Stasiun</h5>
            <table class="table mt-3 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="py-3">Nama Stasiun</th>
                        <th class="py-3">Jumlah Tiket</th>
                        <th class="py-3">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stasiunStats as $stat)
                    <tr>
                        <td class="py-3">{{ $stat->stasiun_asal }}</td>
                        <td>{{ $stat->total }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($stat->pendapatan, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
