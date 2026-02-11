<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminPengingatController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;

        // Pelanggan yang memiliki tagihan belum dibayar pada bulan & tahun tertentu
        $pelangganBelumBayar = Pelanggan::whereHas('tagihans', function ($query) use ($bulan, $tahun) {
            $query->where('status', 'belum_dibayar')
                  ->whereMonth('created_at', $bulan)
                  ->whereYear('created_at', $tahun);
        })->with(['tagihans' => function ($query) use ($bulan, $tahun) {
            $query->where('status', 'belum_dibayar')
                  ->whereMonth('created_at', $bulan)
                  ->whereYear('created_at', $tahun);
        }])->get();

        $bulanSekarang = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');

        return view('admin.pengingat', compact('pelangganBelumBayar', 'bulan', 'tahun', 'bulanSekarang'));
    }
}
