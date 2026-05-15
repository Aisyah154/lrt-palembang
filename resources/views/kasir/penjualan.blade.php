<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - LRT Palembang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; }
        .sidebar { height: 100vh; background: #003366; color: white; position: fixed; width: 250px; padding: 20px; z-index: 1000; }
        .main { margin-left: 250px; padding: 30px; min-height: 100vh; }
        .nav-link { color: #bdc3c7; margin-bottom: 10px; display: flex; align-items: center; padding: 12px; text-decoration: none; }
        .nav-link.active { color: white !important; background: rgba(255,255,255,0.1); border-radius: 8px; }
        .nav-link.active i { color: #e67e22; }
        .card-ticket { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .info-box { background-color: #d1f3ff; border-radius: 10px; padding: 20px; border: none; }
        .font-monospace { font-family: 'Courier New', Courier, monospace; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4 p-2 bg-white rounded">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" width="100">
    </div>
    <h5 class="text-center mb-4 fw-bold">KASIR</h5>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="/kasir/penjualan" class="nav-link {{ Request::is('kasir/penjualan') ? 'active' : '' }}">
                <i class="fa fa-ticket-alt me-2"></i> Penjualan Tiket
            </a>
        </li>
        <li class="nav-item">
            <a href="/kasir/riwayat" class="nav-link {{ Request::is('kasir/riwayat') ? 'active' : '' }}">
                <i class="fa fa-history me-2"></i> Riwayat Data Tiket
            </a>
        </li>
        <li class="nav-item mt-4">
            <!-- Form Logout POST -->
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa fa-sign-out-alt me-2"></i> Keluar
            </a>
        </li>
    </ul>
</div>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Input Penjualan Tiket</h2>
            <p class="text-muted">Selamat bertugas, {{ auth()->user()->name }}</p>
        </div>
        <div class="text-end">
            <span class="badge bg-primary px-3 py-2 fs-6 shadow-sm">
                <i class="fa fa-map-marker-alt me-2"></i>Stasiun: {{ auth()->user()->stasiun_tugas }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-7">
            <div class="card card-ticket p-4 bg-white mb-4">
                <form action="/kasir/transaksi" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Stasiun Asal</label>
                        <input type="text" class="form-control bg-light py-2" value="{{ auth()->user()->stasiun_tugas }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Stasiun Tujuan</label>
                        <select name="stasiun_tujuan" class="form-select py-2" required>
                            <option value="" disabled selected>Pilih Stasiun Tujuan...</option>
                            @foreach(['DJKA', 'JAKABARING', 'POLRESTA', 'AMPERA', 'CINDE', 'DISHUB', 'BUMI SRIWIJAYA', 'DEMANG', 'GARUDA DEMPO', 'RSUD', 'PUNTI KAYU', 'ASRAMA HAJI', 'BANDARA SULTAN MAHMUD BADARUDIN II'] as $s)
                                @if($s != auth()->user()->stasiun_tugas)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Jumlah Tiket</label>
                            <input type="number" name="jumlah_beli" class="form-control py-2" min="1" value="1" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select py-2">
                                <option value="Tunai">Tunai / Cash</option>
                                <option value="KUE">Kartu Elektronik (KUE)</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow">
                        <i class="fa fa-save me-2"></i> KONFIRMASI & SIMPAN TRANSAKSI
                    </button>
                </form>
            </div>

            <!-- Bagian Preview: Tetap muncul jika ada data di variabel $previewTiket -->
            @if(isset($previewTiket) && $previewTiket->count() > 0)
            <div class="card card-ticket p-4 bg-white border-primary border-top border-4 shadow">
                <h5 class="fw-bold text-primary mb-3"><i class="fa fa-eye me-2"></i>Preview Transaksi Terakhir</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Tiket</th>
                                <th>Tujuan</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($previewTiket as $t)
                            <tr>
                                <td class="font-monospace small">{{ $t->kode_tiket }}</td>
                                <td>{{ $t->stasiun_tujuan }}</td>
                                <td>Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex gap-3 mt-3">
                    <form action="/kasir/cetak-preview" method="POST" target="_blank" class="flex-fill">
                        @csrf
                        <input type="hidden" name="format" value="pdf">
                        <input type="hidden" name="batch_id" value="{{ $previewTiket[0]->batch_id }}">
                        <button type="submit" class="btn btn-outline-primary w-100 fw-bold py-2">
                            <i class="fa fa-file-pdf me-2"></i> CETAK PDF
                        </button>
                    </form>

                    <form action="/kasir/cetak-preview" method="POST" target="_blank" class="flex-fill">
                        @csrf
                        <input type="hidden" name="format" value="excel">
                        <input type="hidden" name="batch_id" value="{{ $previewTiket[0]->batch_id }}">
                        <button type="submit" class="btn btn-outline-success w-100 fw-bold py-2">
                            <i class="fa fa-file-excel me-2"></i> CETAK EXCEL
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
        
        <div class="col-md-5">
            <div class="info-box shadow-sm mb-4">
                <h5 class="fw-bold"><i class="fa fa-info-circle me-2"></i>Informasi Harga</h5>
                <hr>
                <p class="mb-2">Harga Tiket Umum: <strong>Rp 5.000</strong></p>
                <p class="mb-0">Khusus tujuan <strong>BANDARA SMB II</strong>: <strong>Rp 10.000</strong></p>
            </div>

            <div class="card card-ticket p-4 bg-white">
                <h6 class="fw-bold text-muted mb-3">INSTRUKSI KASIR</h6>
                <ol class="small text-muted ps-3">
                    <li>Input tujuan dan jumlah tiket dengan benar.</li>
                    <li>Klik <strong>Konfirmasi</strong> untuk menyimpan data ke sistem.</li>
                    <li>Periksa rincian pada tabel <strong>Preview</strong> yang muncul.</li>
                    <li>Klik tombol cetak (PDF/Excel) untuk menyerahkan struk ke penumpang.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>