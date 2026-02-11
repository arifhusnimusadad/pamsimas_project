<?php

namespace App\Http\Controllers;

use App\Models\PembayaranLog;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class AdminVerifikasiController extends Controller
{
    public function index()
    {
        $pembayarans = PembayaranLog::where('status_verifikasi', 'pending')->with('tagihan.pelanggan')->get();

        return view('admin.verifikasi_bayar', compact('pembayarans'));
    }

    public function show($id)
    {
        $pembayaran = PembayaranLog::with('tagihan.pelanggan')->findOrFail($id);
        return view('admin.verifikasi_show', compact('pembayaran'));
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:terverifikasi,ditolak',
        ]);

        $pembayaran = PembayaranLog::findOrFail($id);
        $pembayaran->status_verifikasi = $request->status_verifikasi;
        $pembayaran->save();

        if ($request->status_verifikasi == 'terverifikasi') {
            $pembayaran->tagihan->update(['status' => 'dibayar']);
        }

        return redirect()->route('admin.verifikasi.index')->with('success', 'Pembayaran berhasil diverifikasi.');
    }
}
