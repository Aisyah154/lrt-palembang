<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Data Tiket - LRT Palembang</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { height: 100vh; background: #003366; color: white; position: fixed; width: 250px; padding: 20px; z-index: 100; }
        .main { margin-left: 250px; padding: 30px; min-height: 100vh; }
        .nav-link { color: #ccc; margin-bottom: 10px; transition: 0.3s; }
        .nav-link:hover { color: white; }
        .nav-link.active { color: white !important; font-weight: bold; }
        .nav-link.active i { color: #e67e22; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); }
        .table thead th { background-color: #003366; color: #ffffff; padding: 12px; text-align: center; border: 1px solid #dee2e6; }
        .table tbody td { border: 1px solid #dee2e6; padding: 10px; vertical-align: middle; }
        .print-only-header { display: none; }
        @media print {
            .sidebar, .btn, form, .nav, .text-danger, h3, 
            th:last-child, td:last-child { 
                display: none !important; 
            }
            .main { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
            .table-container { box-shadow: none !important; padding: 0 !important; }
            table { width: 100% !important; border: 1px solid #000 !important; }
            .table thead th {
                background-color: #003366 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .print-only-header {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
            }
            .print-only-header h2 { font-weight: bold; color: #003366; margin-bottom: 5px; }
            .print-only-header p { font-size: 11pt; margin-top: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4 p-2 bg-white rounded">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" width="100" alt="Logo KAI">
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
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa fa-sign-out-alt me-2"></i> Keluar
            </a>
        </li>
    </ul>
</div>

<div class="main">
    <div class="row align-items-center mb-4">
        <div class="col-md-4">
            <h3 class="fw-bold mb-0">Riwayat Data Tiket</h3>
        </div>
        <div class="col-md-8">
            <div class="d-flex justify-content-end gap-2">
                <form action="{{ route('riwayat.index') }}" method="GET" class="d-flex gap-2">
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
                    <select name="tujuan" class="form-select form-select-sm" style="width: 150px;">
                        <option value="">Semua Tujuan</option>
                        @foreach($listStasiun as $s)
                            <option value="{{ $s }}" {{ request('tujuan') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-secondary">
                        <i class="fa fa-filter me-1"></i> Filter
                    </button>
                </form>

                <button type="button" onclick="printTable()" class="btn btn-sm btn-success shadow-sm">
                    <i class="fa fa-file-pdf me-1"></i> Cetak PDF
                </button>

                <a href="/kasir/penjualan" class="btn btn-sm btn-primary px-3 shadow-sm">
                    <i class="fa fa-plus me-1"></i> Tambah Tiket
                </a>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="print-only-header">
            <h2>RIWAYAT DATA TIKET</h2>
            <p>
                LRT SUMATERA SELATAN <br>
                @if(request('tanggal')) Tanggal: {{ request('tanggal') }} @endif
                @if(request('tujuan')) | Tujuan: {{ request('tujuan') }} @endif
            </p>
        </div>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kode Tiket</th>
                    <th>Tujuan</th>
                    <th>Harga</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $t)
                <tr>
                    <td class="text-center">{{ $t->created_at->format('H:i:s') }}</td>
                    <td class="fw-bold">{{ $t->kode_tiket }}</td>
                    <td>{{ $t->stasiun_tujuan }}</td>
                    <td>Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $t->metode_pembayaran }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('tiket.cetakSatu', $t->id) }}" target="_blank" class="btn btn-sm btn-info text-white"><i class="fa fa-print"></i></a>
                            <a href="{{ url('/kasir/tiket/edit/'.$t->id) }}" class="btn btn-sm btn-warning text-white"><i class="fa fa-edit"></i></a>
                            <form id="delete-form-{{ $t->id }}" action="{{ url('/kasir/tiket/delete/'.$t->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDelete('{{ $t->id }}')" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function printTable() {
        window.print();
    }
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus data ini?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); }
        })
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false });
    @endif
</script>

</body>
</html>