<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Tagihan;
use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasDashboardController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $bulanLalu = $bulan - 1;
        $tahunLalu = $tahun;

        if ($bulan == 1) {
            $bulanLalu = 12;
            $tahunLalu -= 1;
        }

        // Filter hanya pelanggan aktif milik petugas yang login
        $totalPelanggan = Pelanggan::where('petugas_id', Auth::id())
            ->where('status', 'aktif')
            ->count();

        $totalPelangganBulanLalu = Pelanggan::where('petugas_id', Auth::id())
            ->where('status', 'aktif')
            ->whereMonth('created_at', $bulanLalu)
            ->whereYear('created_at', $tahunLalu)
            ->count();

        $selisihPelanggan = $totalPelanggan - $totalPelangganBulanLalu;

        // Ambil ID pelanggan milik petugas
        $pelangganIds = Pelanggan::where('petugas_id', Auth::id())
            ->where('status', 'aktif')
            ->pluck('id');

        // Tagihan belum lunas pelanggan milik petugas
        $tagihanBelumLunas = Tagihan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->where('status', 'belum_dibayar')
            ->count();

        $tagihanBelumLunasLalu = Tagihan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulanLalu)
            ->whereYear('created_at', $tahunLalu)
            ->where('status', 'belum_dibayar')
            ->count();

        $selisihTagihanBelumLunas = $tagihanBelumLunas - $tagihanBelumLunasLalu;

        $totalTagihan = Tagihan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('biaya');

        $totalTagihanLalu = Tagihan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulanLalu)
            ->whereYear('created_at', $tahunLalu)
            ->sum('biaya');

        $selisihTagihan = $totalTagihan - $totalTagihanLalu;

        $totalPemakaian = Tagihan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('pemakaian');

        $totalPemakaianLalu = Tagihan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulanLalu)
            ->whereYear('created_at', $tahunLalu)
            ->sum('pemakaian');

        $selisihPemakaian = $totalPemakaian - $totalPemakaianLalu;

        $totalBelumCatat = Pelanggan::whereIn('id', $pelangganIds)
            ->whereDoesntHave('meterans', function ($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_catat', $bulan)
                    ->whereYear('tanggal_catat', $tahun);
            })->count();

        $totalBelumCatatLalu = Pelanggan::whereIn('id', $pelangganIds)
            ->whereDoesntHave('meterans', function ($query) use ($bulanLalu, $tahunLalu) {
                $query->whereMonth('tanggal_catat', $bulanLalu)
                    ->whereYear('tanggal_catat', $tahunLalu);
            })->count();

        $selisihBelumCatat = $totalBelumCatat - $totalBelumCatatLalu;

        $totalKeluhan = Keluhan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $totalKeluhanLalu = Keluhan::whereIn('pelanggan_id', $pelangganIds)
            ->whereMonth('created_at', $bulanLalu)
            ->whereYear('created_at', $tahunLalu)
            ->count();

        $selisihKeluhan = $totalKeluhan - $totalKeluhanLalu;

        $dataStatistik = Tagihan::whereIn('pelanggan_id', $pelangganIds)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as bulan, SUM(biaya) as total_tagihan, SUM(pemakaian) as total_pemakaian')
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();
        $namaPetugas = Auth::user()->name;

        return view('petugas.dashboard', compact(
            'totalPelanggan',
            'tagihanBelumLunas',
            'totalTagihan',
            'totalPemakaian',
            'totalBelumCatat',
            'totalKeluhan',
            'selisihPelanggan',
            'selisihTagihanBelumLunas',
            'selisihTagihan',
            'selisihPemakaian',
            'selisihBelumCatat',
            'selisihKeluhan',
            'bulan',
            'tahun',
            'dataStatistik',
            'namaPetugas'
        ));
    }
}
