<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LrtController extends Controller
{
    public function indexPenjualan()
    {
        $previewTiket = null;
        if (session()->has('last_batch_id')) {
            $previewTiket = Tiket::where('batch_id', session('last_batch_id'))->get();
        }

        return view('kasir.penjualan', compact('previewTiket'));
    }
    public function storeTransaksi(Request $request)
    {
        $request->validate([
            'jumlah_beli' => 'required|integer|min:1',
            'stasiun_tujuan' => 'required',
            'metode_pembayaran' => 'required'
        ]);
        $jumlah = $request->jumlah_beli;
        $batch_id = time() . Str::random(5); 
        for ($i = 0; $i < $jumlah; $i++) {
            $harga = ($request->stasiun_tujuan == 'BANDARA SULTAN MAHMUD BADARUDIN II' || auth()->user()->stasiun_tugas == 'BANDARA SULTAN MAHMUD BADARUDIN II') ? 10000 : 5000;
            Tiket::create([
                'kode_tiket' => 'LRT-' . time() . strtoupper(Str::random(5)),
                'user_id' => auth()->id(),
                'stasiun_asal' => auth()->user()->stasiun_tugas,
                'stasiun_tujuan' => $request->stasiun_tujuan,
                'harga' => $harga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'batch_id' => $batch_id,
            ]);
        }
        session(['last_batch_id' => $batch_id]);

        return redirect('/kasir/penjualan')->with('success', 'Transaksi berhasil dibuat. Silahkan cek preview di bawah sebelum mencetak.');
    }
    public function riwayat(Request $request)
    {
        $query = Tiket::where('user_id', auth()->id());
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }
        if ($request->filled('tujuan')) {
            $query->where('stasiun_tujuan', $request->tujuan);
        }
        $riwayat = $query->orderBy('created_at', 'desc')->get();
        $listStasiun = ['DJKA', 'JAKABARING', 'POLRESTA', 'AMPERA', 'CINDE', 'DISHUB', 'BUMI SRIWIJAYA', 'DEMANG', 'GARUDA DEMPO', 'RSUD', 'PUNTI KAYU', 'ASRAMA HAJI', 'BANDARA SULTAN MAHMUD BADARUDIN II'];
        return view('kasir.riwayat', compact('riwayat', 'listStasiun'));
    }
    public function cetakPdfMassal(Request $request)
    {
    $query = Tiket::query(); 
    if ($request->filled('tanggal')) {
        $query->whereDate('created_at', $request->tanggal);
    }
    if ($request->filled('tujuan')) {
        $query->where('stasiun_tujuan', $request->tujuan);
    }
    $dataTiket = $query->orderBy('created_at', 'desc')->get();
    if ($dataTiket->isEmpty()) {
        return back()->with('error', 'Tidak ada data untuk dicetak.');
    }
    return view('kasir.struk_pdf', compact('dataTiket'));
    }
    public function cetakSatuTiket($id)
    {
        $dataTiket = Tiket::where('id', $id)->where('user_id', auth()->id())->get();
        return view('kasir.struk_pdf', compact('dataTiket'));
    }
    public function editTiket($id) {
        $tiket = Tiket::findOrFail($id);
        $listStasiun = ['DJKA', 'JAKABARING', 'POLRESTA', 'AMPERA', 'CINDE', 'DISHUB', 'BUMI SRIWIJAYA', 'DEMANG', 'GARUDA DEMPO', 'RSUD', 'PUNTI KAYU', 'ASRAMA HAJI', 'BANDARA SULTAN MAHMUD BADARUDIN II'];
        return view('kasir.edit_tiket', compact('tiket', 'listStasiun'));
    }
    public function updateTiket(Request $request, $id) {
        $request->validate(['stasiun_tujuan' => 'required', 'metode_pembayaran' => 'required']);
        $tiket = Tiket::findOrFail($id);
        $harga = (str_contains($request->stasiun_tujuan, 'BANDARA')) ? 10000 : 5000;
        $tiket->update([
            'stasiun_tujuan' => $request->stasiun_tujuan, 
            'metode_pembayaran' => $request->metode_pembayaran, 
            'harga' => $harga
        ]);
        return redirect('/kasir/riwayat')->with('success', 'Data tiket berhasil diperbarui!');
    }
    public function destroyTiket($id) {
        Tiket::findOrFail($id)->delete();
        return redirect('/kasir/riwayat')->with('success', 'Tiket berhasil dihapus!');
    }
    public function cetakPreview(Request $request)
    {
        $format = $request->input('format');
        $batch_id = $request->input('batch_id');

        if (!$batch_id) {
            return back()->with('error', 'Batch ID tidak ditemukan.');
        }
        $dataTiket = Tiket::where('batch_id', $batch_id)->get();

        if ($dataTiket->isEmpty()) {
            return back()->with('error', 'Data transaksi tidak ditemukan.');
        }
        if ($format == 'pdf') {
            return view('kasir.struk_pdf', compact('dataTiket'));
        } else {
            return view('kasir.struk_excel', compact('dataTiket'));
        }
    }
    public function dashboardOwner()
    {
        $stasiunStats = Tiket::select('stasiun_asal',
                        DB::raw('count(*) as total'),
                        DB::raw('sum(harga) as pendapatan'))
                        ->groupBy('stasiun_asal')
                        ->get();
        $totalPendapatan = Tiket::sum('harga');
        $totalTiket = Tiket::count();
        return view('owner.dashboard', compact('stasiunStats', 'totalPendapatan', 'totalTiket'));
    }
    public function laporanOwner(Request $request)
    {
        $query = Tiket::query();
        if ($request->stasiun) { $query->where('stasiun_asal', $request->stasiun); }
        if ($request->bulan) {
            $query->whereMonth('created_at', date('m', strtotime($request->bulan)))
                  ->whereYear('created_at', date('Y', strtotime($request->bulan)));
        }
        $tikets = $query->latest()->get();
        $listStasiun = ['DJKA', 'JAKABARING', 'POLRESTA', 'AMPERA', 'CINDE', 'DISHUB', 'BUMI SRIWIJAYA', 'DEMANG', 'GARUDA DEMPO', 'RSUD', 'PUNTI KAYU', 'ASRAMA HAJI', 'BANDARA SMB II'];
        return view('owner.laporan', compact('tikets', 'listStasiun'));
    }
}

