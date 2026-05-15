
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan - LRT Palembang</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
    <style>
        .sidebar { height: 100vh; background: #003366; color: white; position: fixed; width: 250px; padding: 20px; }
        .main-content { margin-left: 260px; padding: 30px; background: #f8f9fa; min-height: 100vh; }
        .card-box { border-radius: 15px; border: none; transition: 0.3s; }
        .nav-link { color: #ccc; transition: 0.3s; }
        .nav-link.active { color: white; font-weight: bold; }
        .nav-link:hover { color: white; }

        @media print {
            .no-print, .sidebar { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>

<div class="sidebar no-print">
    <div class="text-center mb-4 p-2 bg-white rounded shadow-sm">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" width="100">
    </div>
   
    <h5 class="text-center mb-4 fw-bold">PEMILIK</h5>
    <hr>
   
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="/owner/dashboard" class="nav-link">
                <i class="fa fa-home me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="/owner/laporan" class="nav-link active">
                <i class="fa fa-file-invoice me-2"></i> Laporan Penjualan
            </a>
        </li>
        <li class="nav-item mt-4">
            <form action="/logout" method="POST" id="logout-form">
                @csrf
                <a href="#" onclick="document.getElementById('logout-form').submit();" class="nav-link text-danger">
                    <i class="fa fa-sign-out-alt me-2"></i> Keluar
                </a>
            </form>
        </li>
    </ul>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h3 class="fw-bold">Laporan Penjualan Tiket</h3>
                <p class="text-muted">Ringkasan performa penjualan LRT Palembang.</p>
            </div>
        </div>

        <div class="card card-box bg-white p-4 shadow-sm mb-4 no-print">
            <form action="/owner/laporan" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Stasiun</label>
                    <select name="stasiun" class="form-select border-gray-300">
                        <option value="">Semua Stasiun</option>
                        @foreach($listStasiun as $ls)
                        <option value="{{ $ls }}" {{ request('stasiun') == $ls ? 'selected' : '' }}>{{ $ls }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Bulan</label>
                    <input type="month" name="bulan" class="form-control border-gray-300" value="{{ request('bulan') ?? date('Y-m') }}">
                </div>
                <div class="col-md-5 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary px-4">Filter</button>
                    <button type="button" onclick="window.print()" class="btn btn-danger px-4">Cetak PDF</button>
                    <button type="button" onclick="exportToExcel()" class="btn btn-success px-4">Excel</button>
                </div>
            </form>
        </div>

        <div class="row mb-4 no-print">
            <div class="col-md-6">
                <div class="card card-box bg-white p-4 shadow-sm border-start border-primary border-4">
                    <small class="text-muted">Total Pendapatan</small>
                    <h2 class="text-primary fw-bold mb-0">Rp {{ number_format($tikets->sum('harga'), 0, ',', '.') }}</h2>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-box bg-white p-4 shadow-sm border-start border-success border-4">
                    <small class="text-muted">Tiket Terjual</small>
                    <h2 class="text-success fw-bold mb-0">{{ $tikets->count() }} <small class="text-muted" style="font-size: 14px;">Tiket</small></h2>
                </div>
            </div>
        </div>

        <!-- AREA LAPORAN (yang akan diekspor ke Excel) -->
        <div id="reportArea" class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
            <div class="p-5">
                <!-- Bagian Header: Logo & Judul -->
                <div class="text-center mb-5" id="exportHeader">
                    <div class="logo-wrapper" style="text-align: center;">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" width="100" alt="Logo KAI">
                    </div>
                    <h3 class="fw-bold" style="color: #003366;">LAPORAN PENJUALAN TIKET</h3>
                    <h5 class="fw-bold">PT KAI PALEMBANG SUMATERA SELATAN</h5>
                    <p class="text-muted">Periode: {{ request('bulan') ?? date('Y-m') }} | Stasiun: {{ request('stasiun') ?? 'Semua' }}</p>
                    <hr class="border-2 border-dark opacity-100">
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th class="py-3">No</th>
                                <th>Tanggal</th>
                                <th>Kode Tiket</th>
                                <th>Asal</th>
                                <th>Tujuan</th>
                                <th>Metode</th>
                                <th class="text-end px-4">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tikets as $index => $t)
                            <tr class="text-center border-bottom">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $t->created_at->format('d/m/Y') }}</td>
                                <td class="font-monospace small">{{ $t->kode_tiket }}</td>
                                <td>{{ $t->stasiun_asal }}</td>
                                <td>{{ $t->stasiun_tujuan }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $t->metode_pembayaran }}</span></td>
                                <td class="text-end px-4 fw-bold">Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted fst-italic">Tidak ada data penjualan pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <td colspan="6" class="text-end py-3">TOTAL</td>
                                <td class="text-end px-4 text-primary fs-5">Rp {{ number_format($tikets->sum('harga'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function exportToExcel() {
        const originalReport = document.getElementById('reportArea');
        if (!originalReport) return;
        const cloneReport = originalReport.cloneNode(true);
        const allImages = cloneReport.querySelectorAll('img');
        allImages.forEach(img => {
            const src = img.getAttribute('src') || '';
            if (src.includes('Logo_PT_Kereta_Api_Indonesia') || src.includes('wikimedia')) {
                img.remove();
            }
        });
        const logoWrappers = cloneReport.querySelectorAll('.logo-wrapper');
        logoWrappers.forEach(wrapper => {
            if (wrapper.innerHTML.trim() === '' || !wrapper.querySelector('img')) {
                wrapper.remove();
            }
        });
        const excelStyle = `
            <style>
                body {
                    margin: 30px 20px;
                    font-family: Calibri, 'Segoe UI', Arial, sans-serif;
                }
                table {
                    border-collapse: collapse;
                    width: 100%;
                    margin-top: 20px;
                }
                th, td {
                    border: 1px solid #000000 !important;
                    padding: 8px 10px !important;
                    vertical-align: middle;
                }
                th {
                    background-color: #212529;
                    color: white;
                    text-align: center !important;
                    font-weight: bold;
                }
                td {
                    text-align: center;
                }
                td:last-child {
                    text-align: right !important;
                }
                tfoot td {
                    background-color: #f2f2f2;
                    font-weight: bold;
                }
                tfoot td:first-child {
                    text-align: right !important;
                }
                .badge {
                    border: 1px solid #aaa;
                    background: #f8f9fa;
                    padding: 2px 8px;
                    border-radius: 12px;
                    display: inline-block;
                }
                h3, h5, p {
                    margin: 5px 0;
                    text-align: center !important;
                }
                hr {
                    border-top: 2px solid #003366;
                    margin: 15px auto;
                    width: 100%;
                }
                .text-center {
                    text-align: center !important;
                }
            </style>
        `;
        const htmlContent = `<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan_Penjualan_LRT_{{ date("Ymd") }}</title>
            ${excelStyle}
        </head>
        <body>
            ${cloneReport.outerHTML}
        </body>
        </html>`;
        const blob = new Blob(['\uFEFF' + htmlContent], { type: 'application/vnd.ms-excel' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.href = url;
        link.download = `Laporan_Penjualan_LRT_{{ date("Ymd") }}.xls`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }
</script>
</body>
</html>
