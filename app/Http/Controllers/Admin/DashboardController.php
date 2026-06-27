<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlat          = Alat::count();
        $transaksiBerjalan  = Penyewaan::where('status', 'berjalan')->count();
        $alatKritis         = Alat::whereColumn('jam_operasional', '>=', 'threshold_jam')->count();
        $totalPendapatan    = Pembayaran::where('status', 'dibayar')->sum('total_bayar');
        $alatMaintenance    = Alat::where('status', 'maintenance')->count();

        $daftarAlat = Alat::with('kategoriAlat')
            ->orderByRaw('CASE WHEN jam_operasional >= threshold_jam THEN 0 ELSE 1 END')
            ->orderByDesc('jam_operasional')
            ->get();

        $alertThreshold = Alat::whereColumn('jam_operasional', '>=', 'threshold_jam')
            ->orWhere('status_kesehatan', 'perlu_perawatan')
            ->orWhere('status_kesehatan', 'rusak')
            ->with('kategoriAlat')
            ->get();

        $pendapatanBulanan = Pembayaran::where('status', 'dibayar')
            ->whereNotNull('tanggal_bayar')
            ->selectRaw("DATE_FORMAT(tanggal_bayar, '%Y-%m') as bulan, SUM(total_bayar) as total")
            ->groupBy('bulan')
            ->orderBy('bulan', 'desc')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalAlat',
            'transaksiBerjalan',
            'alatKritis',
            'totalPendapatan',
            'alatMaintenance',
            'daftarAlat',
            'alertThreshold',
            'pendapatanBulanan'
        ));
    }

    /**
     * Halaman monitoring real-time kesehatan mesin.
     */
    public function monitoring()
    {
        return view('admin.monitoring');
    }

    /**
     * Endpoint JSON untuk refresh data monitoring (AJAX polling).
     */
    public function monitoringData()
    {
        $alat = Alat::with('kategoriAlat')
            ->orderByRaw('CASE WHEN jam_operasional >= threshold_jam THEN 0 ELSE 1 END')
            ->get()
            ->map(function ($item) {
                $persen = $item->threshold_jam > 0
                    ? min(100, round(($item->jam_operasional / $item->threshold_jam) * 100))
                    : 0;

                $sisaUmur = $item->threshold_jam > 0
                    ? max(0, 100 - round(($item->jam_operasional / $item->threshold_jam) * 100))
                    : 100;

                return [
                    'id_alat'           => $item->id_alat,
                    'nama_alat'         => $item->nama_alat,
                    'kategori'          => $item->kategoriAlat->nama_kategori ?? '-',
                    'jam_operasional'   => $item->jam_operasional,
                    'threshold_jam'     => $item->threshold_jam,
                    'persen_penggunaan' => $persen,
                    'sisa_umur'         => $sisaUmur,
                    'status'            => $item->status,
                    'status_kesehatan'  => $item->status_kesehatan,
                    'layak_disewa'      => $item->layak_disewa,
                    'skor_kesehatan'    => $item->skor_kesehatan,
                    'kritis'            => $item->jam_operasional >= $item->threshold_jam,
                ];
            });

        $stats = [
            'total_alat'         => Alat::count(),
            'alat_kritis'        => Alat::whereColumn('jam_operasional', '>=', 'threshold_jam')->count(),
            'alat_maintenance'   => Alat::where('status', 'maintenance')->count(),
            'transaksi_berjalan' => Penyewaan::where('status', 'berjalan')->count(),
            'updated_at'         => now()->format('H:i:s'),
        ];

        return response()->json([
            'stats' => $stats,
            'alat'  => $alat,
        ]);
    }
}
