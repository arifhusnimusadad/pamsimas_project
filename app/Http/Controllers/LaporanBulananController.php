<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Http\Request;
use PDF;
use Illuminate\Support\Facades\Auth;

class LaporanBulananController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $tagihans = Tagihan::with('pelanggan', 'meteran')
            ->where('petugas_id', Auth::id())
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        return view('petugas.laporan_bulanan', compact('tagihans', 'bulan', 'tahun'));
    }

    public function export(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $tagihans = Tagihan::with('pelanggan', 'meteran')
            ->where('petugas_id', Auth::id())
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        $pdf = PDF::loadView('exports.laporan_bulanan', compact('tagihans', 'bulan', 'tahun'));
        return $pdf->download('laporan_bulanan.pdf');
    }
}
