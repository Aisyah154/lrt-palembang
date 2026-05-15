<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tiket - LRT Palembang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { height: 100vh; background: #003366; color: white; position: fixed; width: 250px; padding: 20px; }
        .main { margin-left: 260px; padding: 30px; background: #f8f9fa; min-height: 100vh; }
        .card-edit { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .nav-link { color: #ccc; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4 p-2 bg-white rounded">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" width="100">
    </div>
    <h5 class="text-center mb-4 fw-bold">PANEL KASIR</h5>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item"><a href="/kasir/penjualan" class="nav-link"><i class="fa fa-ticket-alt me-2"></i> Penjualan Tiket</a></li>
        <li class="nav-item"><a href="/kasir/riwayat" class="nav-link"><i class="fa fa-history me-2"></i> Riwayat Data Tiket</a></li>
    </ul>
</div>

<div class="main">
    <div class="mb-4">
        <h3><i class="fa fa-edit me-2"></i>Edit Data Tiket</h3>
        <p class="text-muted">Kode Tiket: <strong>{{ $tiket->kode_tiket }}</strong></p>
    </div>

    <div class="col-md-6">
        <div class="card card-edit p-4 bg-white">
            <form action="{{ route('tiket.update', $tiket->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Stasiun Asal</label>
                    <input type="text" class="form-control bg-light" value="{{ $tiket->stasiun_asal }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Stasiun Tujuan</label>
                    <select name="stasiun_tujuan" class="form-select" required>
                        @foreach($listStasiun as $s)
                            @if($s != $tiket->stasiun_asal)
                                <option value="{{ $s }}" {{ $tiket->stasiun_tujuan == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="form-select">
                        <option value="Tunai" {{ $tiket->metode_pembayaran == 'Tunai' ? 'selected' : '' }}>Tunai / Cash</option>
                        <option value="KUE" {{ $tiket->metode_pembayaran == 'KUE' ? 'selected' : '' }}>Kartu Elektronik (KUE)</option>
                        <option value="QRIS" {{ $tiket->metode_pembayaran == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">SIMPAN PERUBAHAN</button>
                    <a href="/kasir/riwayat" class="btn btn-outline-secondary px-4">BATAL</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>