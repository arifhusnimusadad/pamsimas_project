<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemutusanSambungan;
use Illuminate\Support\Facades\Auth;

class PemutusanController extends Controller
{
    

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required',
            'alasan' => 'required',
            'tanggal_pemutusan' => 'required|date',
        ]);

        // Ambil data pelanggan berdasarkan user yang login
        $pelanggan = \App\Models\Pelanggan::where('user_id', Auth::id())->first();

        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Data pelanggan tidak ditemukan.');
        }

        // Cek apakah ada permintaan pemutusan yang masih pending atau proses
        $cekPermintaan = PemutusanSambungan::where('pelanggan_id', $pelanggan->id)
            ->whereIn('status', ['pending', 'proses'])
            ->first();

        if ($cekPermintaan) {
            return redirect()->back()->with('error', 'Pengajuan sebelumnya belum diproses atau selesai. Mohon tunggu hingga pengajuan sebelumnya selesai.');
        }

        // Jika tidak ada pengajuan yang sedang diproses, buat pengajuan baru
        PemutusanSambungan::create([
            'pelanggan_id' => $pelanggan->id,
            'tipe' => $request->tipe,
            'alasan' => $request->alasan,
            'tanggal_pemutusan' => $request->tanggal_pemutusan,
            'status' => 'pending', // Tambahkan default status jika kamu pakai kolom status
        ]);

        return redirect()->back()->with('success', 'Permintaan pemutusan telah berhasil dikirim.');
    }
}
