@php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Struk_LRT_".time().".xls");
@endphp
<style>
    .text-center { text-align: center; }
    .bold { font-weight: bold; }
    /* Definisi style untuk header agar lebih rapi */
    .header-cell { 
        background-color: #003366; 
        color: #ffffff; 
        font-weight: bold;
        text-align: center;
    }
</style>

<table border="1">
    <thead>
        <tr>
            <th colspan="5" class="text-center bold">STRUK PENJUALAN TIKET LRT PALEMBANG</th>
        </tr>
        <!-- Warna dipindah ke TH masing-masing agar tidak bocor ke kanan -->
        <tr>
            <th class="header-cell">No</th>
            <th class="header-cell">Kode Tiket</th>
            <th class="header-cell">Asal -> Tujuan</th>
            <th class="header-cell">Metode</th>
            <th class="header-cell">Harga</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dataTiket as $index => $t)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ $t->kode_tiket }}</td>
            <td>{{ $t->stasiun_asal }} -> {{ $t->stasiun_tujuan }}</td>
            <td>{{ $t->metode_pembayaran }}</td>
            <td class="text-right">{{ number_format($t->harga, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" class="bold" style="text-align: right;">TOTAL</th>
            <th class="bold">{{ number_format(collect($dataTiket)->sum('harga'), 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>
