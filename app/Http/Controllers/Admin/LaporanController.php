<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil bulan dan tahun dari query string atau default ke bulan & tahun sekarang
        $bulan = $request->get('bulan', Carbon::now()->format('m'));
        $tahun = $request->get('tahun', Carbon::now()->format('Y'));

        // Ambil semua tagihan tahun tersebut
        $tahunan = Tagihan::with('pelanggan')
            ->whereYear('created_at', $tahun)
            ->get();

        // Filter bulanan berdasarkan bulan & tahun dari created_at
        $bulanan = Tagihan::with('pelanggan')
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->get();

        return view('admin.laporan', compact('bulanan', 'tahunan', 'bulan', 'tahun'));
    }

    public function exportBulanan(Request $request)
{
    $bulan = $request->get('bulan', Carbon::now()->format('m'));
    $tahun = $request->get('tahun', Carbon::now()->format('Y'));

    $bulanan = Tagihan::with('pelanggan')
        ->whereYear('created_at', $tahun)
        ->whereMonth('created_at', $bulan)
        ->get();

    $pdf = PDF::loadView('exports.admin_laporan_bulanan', compact('bulanan', 'bulan', 'tahun'))->setPaper('a4', 'landscape');

    return $pdf->download("laporan_bulanan_{$bulan}_{$tahun}.pdf");
}
public function exportTahunan(Request $request)
{
    $tahun = $request->get('tahun', Carbon::now()->format('Y'));

    $tahunan = Tagihan::with('pelanggan')
        ->whereYear('created_at', $tahun)
        ->get();

    $grouped = $tahunan->groupBy(function($t) {
        return Carbon::parse($t->created_at)->translatedFormat('F');
    });

    $pdf = PDF::loadView('exports.laporan_tahunan', compact('grouped', 'tahun'));
    return $pdf->download("laporan_tahunan_{$tahun}.pdf");
}
}
