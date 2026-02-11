<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Tagihan;
use App\Models\Meteran;
use App\Models\PembayaranLog;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        // Total pelanggan aktif
        $pelangganAktif = Pelanggan::where('status', 'aktif')->count();

        // Total tagihan bulan ini
        $tagihanBulanIni = Tagihan::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('biaya');

        // Total pemakaian meteran bulan ini
        $meteranTerpakai = Meteran::whereMonth('tanggal_catat', $bulan)
            ->whereYear('tanggal_catat', $tahun)
            ->select(DB::raw('SUM(meter_akhir - meter_awal) as total'))
            ->value('total');

        // Total tagihan terbayar bulan ini
        $tagihanTerbayar = Tagihan::where('status', 'dibayar')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        // Tunggakan = tagihan belum dibayar & sudah jatuh tempo
        $tunggakan = Tagihan::where('status', 'belum_dibayar')
            ->where('tanggal_jatuh_tempo', '<', now())
            ->count();

        // Pendapatan bulanan (per bulan sepanjang tahun berjalan)
        $pendapatanBulanan = Tagihan::selectRaw('MONTH(created_at) as bulan, SUM(biaya) as total')
            ->whereYear('created_at', $tahun)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('total', 'bulan')
            ->toArray();

        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $dataGrafik = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataGrafik[] = $pendapatanBulanan[$i] ?? 0;
        }
        $pendapatanBulanIni = PembayaranLog::where('status_verifikasi', 'terverifikasi')
        ->whereMonth('tanggal_bayar', $bulan)
        ->whereYear('tanggal_bayar', $tahun)
        ->join('tagihans', 'pembayaran_logs.tagihan_id', '=', 'tagihans.id')
        ->sum('tagihans.biaya');

        return view('admin.dashboard', compact(
            'pelangganAktif',
            'tagihanBulanIni',
            'meteranTerpakai',
            'tagihanTerbayar',
            'tunggakan',
            'bulanLabels',
            'dataGrafik',
            'pendapatanBulanIni'
        ));
    }
}
