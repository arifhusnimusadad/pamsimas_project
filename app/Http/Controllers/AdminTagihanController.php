<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Http\Request;

class AdminTagihanController extends Controller
{
     public function index(Request $request)
{
    $query = Tagihan::with(['pelanggan', 'meteran', 'pembayaranLog', 'meteran.pelanggan', 'petugas']);

    // Filter nama pelanggan
    if ($request->filled('cari')) {
        $query->whereHas('pelanggan', function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->cari . '%');
        });
    }

    // Filter status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter bulan & tahun
    if ($request->filled('bulan')) {
        $query->whereMonth('created_at', $request->bulan);
    }
    if ($request->filled('tahun')) {
        $query->whereYear('created_at', $request->tahun);
    }

    $tagihans = $query->orderBy('created_at', 'desc')->get();

    return view('admin.tagihan', compact('tagihans'));
}

    public function show($id)
    {
        $tagihan = Tagihan::with(['pelanggan', 'meteran', 'pembayaranLog'])->findOrFail($id);

        return view('admin.detail_tagihan', compact('tagihan'));

    }

}
