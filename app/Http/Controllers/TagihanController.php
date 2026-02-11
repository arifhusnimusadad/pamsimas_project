<?php

namespace App\Http\Controllers;

use App\Models\PembayaranLog;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Carbon\Carbon;
class TagihanController extends Controller
{
    

public function index(Request $request)
{
    $query = Tagihan::with(['pelanggan', 'meteran', 'petugas']);

    // Ambil bulan & tahun sekarang sebagai default
    $bulan = $request->filled('bulan') ? $request->bulan : now()->format('m');
    $tahun = $request->filled('tahun') ? $request->tahun : now()->format('Y');

    // Filter status pembayaran
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter nama pelanggan
    if ($request->filled('search')) {
        $query->whereHas('pelanggan', function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->search . '%');
        });
    }

    // PAKAI FILTER bulan & tahun secara default (walau belum dipilih user)
    $query->where('bulan', 'like', "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "%");

    $tagihans = $query->orderByDesc('bulan')->paginate(10);

    return view('petugas.tagihan_air', compact('tagihans', 'bulan', 'tahun'));
}

    public function konfirmasiPembayaran($id)
{
    $tagihan = Tagihan::with('pembayaranLog')->findOrFail($id);

    if ($tagihan->pembayaranLog && $tagihan->pembayaranLog->metode == 'cash' && $tagihan->pembayaranLog->status_verifikasi == 'pending') {
        $tagihan->pembayaranLog->status_verifikasi = 'terverifikasi';
        $tagihan->pembayaranLog->save();

        $tagihan->status = 'dibayar';
        $tagihan->save();

        return redirect()->route('petugas.tagihan.index')->with('success', 'Pembayaran cash berhasil dikonfirmasi.');
    }

    return redirect()->route('petugas.tagihan.index')->with('error', 'Data tidak valid atau sudah dikonfirmasi.');
}
}