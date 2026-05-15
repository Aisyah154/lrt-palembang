<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk_Tiket_LRT_{{ $dataTiket[0]->kode_tiket }}</title>
    <style>
        /* Pengaturan Ukuran Kertas Struk */
        @page {
            size: 80mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 72mm; /* Area cetak efektif */
            margin: 0 auto;
            padding: 15px 5px;
            background-color: #fff;
            color: #000;
        }
        .ticket-box {
            width: 100%;
            text-align: center;
        }
        .header {
            margin-bottom: 10px;
        }
        .logo-kai {
            width: 50mm; /* Ukuran logo diperbesar agar jelas */
            margin-bottom: 5px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .station-name {
            font-size: 14pt;
            font-weight: bold;
            margin: 2px 0;
        }
        .dashed-line {
            border-top: 1.5px dashed #000;
            margin: 10px 0;
            width: 100%;
        }
        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 15px 0;
        }
        .qr-code {
            margin: 15px auto;
            display: block;
            width: 150px; 
            height: 150px;
          }
        .qr-code svg {
            width: 100%;
            height: 100%;
        }
        .details {
            font-size: 11pt;
            text-align: left;
            line-height: 1.4;
            margin-bottom: 10px;
        }
        .route {
            font-size: 13pt;
            font-weight: bold;
            margin: 8px 0;
            text-transform: uppercase;
        }
        .price {
            font-size: 14pt;
            font-weight: bold;
            margin-top: 5px;
        }

        .footer {
            font-size: 9pt;
            margin-top: 15px;
            line-height: 1.3;
        }
        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    </style>
</head>
<body>
@foreach($dataTiket as $t)
    <div class="ticket-box">
        <div class="header">
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" class="logo-kai">
            <div class="station-name">LRT<br>Sumatera Selatan</div>
        </div>
        <div class="dashed-line"></div>
        <div class="details">
            {{ date('Y-m-d') }}<br>
            {{ date('H:i:s') }}<br>
            <span style="font-weight: bold;">SINGLE TRIP</span>
        
            <div class="route">
                {{ $t->stasiun_asal }} ><br>
                {{ $t->stasiun_tujuan }}
            </div>
            <div class="qr-code">
            {!! \QrCode::size(150)->generate($t->kode_tiket) !!}
            </div>
            <div style="text-align: center; font-size: 10pt;">
                {{ $t->kode_tiket }}<br>
                <div class="price">Rp {{ number_format($t->harga, 0, ',', '.') }},-</div>
            </div>
        </div>
        <div class="dashed-line"></div>
        <div class="footer">
            Terima Kasih Telah Menggunakan<br>
            Jasa Angkutan LRT SumSel
        </div>
    </div>
    @if(!$loop->last)
        <div style="page-break-after: always; margin-top: 50px;"></div>
    @endif
@endforeach
<script>
    window.onload = function() { 
        window.print(); 
        window.onafterprint = function() {
            window.location.href = "{{ url('/kasir/penjualan') }}";
        }
    }
</script>
</body>
</html>
