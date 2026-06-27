<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPenyewaan;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalTransaksi = Penyewaan::count();
        $totalPendapatan = Pembayaran::where('status', 'dibayar')->sum('total_bayar');
        $transaksiDibayar = Pembayaran::where('status', 'dibayar')->count();
        $transaksiPending = Pembayaran::where('status', 'pending')->count();
        $transaksiGagal = Pembayaran::where('status', 'gagal')->count();

        $pendapatanBulanan = Pembayaran::where('status', 'dibayar')
            ->whereNotNull('tanggal_bayar')
            ->selectRaw("DATE_FORMAT(tanggal_bayar, '%Y-%m') as bulan, SUM(total_bayar) as total")
            ->groupBy('bulan')
            ->orderBy('bulan', 'desc')
            ->limit(6)
            ->get();

        $topAlat = DetailPenyewaan::select('id_alat', DB::raw('COUNT(*) as total_sewa'))
            ->groupBy('id_alat')
            ->orderByDesc('total_sewa')
            ->limit(5)
            ->with('alat.kategoriAlat')
            ->get();

        $alatDenganStatus = Alat::with('kategoriAlat')
            ->orderBy('nama_alat')
            ->get();

        return view('admin.laporan.index', compact(
            'totalTransaksi',
            'totalPendapatan',
            'transaksiDibayar',
            'transaksiPending',
            'transaksiGagal',
            'pendapatanBulanan',
            'topAlat',
            'alatDenganStatus'
        ));
    }
}
