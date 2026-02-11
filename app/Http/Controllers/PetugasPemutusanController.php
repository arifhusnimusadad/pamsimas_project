<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemutusanSambungan;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;


class PetugasPemutusanController extends Controller
{
   // Menampilkan semua pengajuan dan form tambah pemutusan
     public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');
    $tipe = $request->input('tipe');

    $query = PemutusanSambungan::with('pelanggan');

    if ($search) {
        $query->whereHas('pelanggan', function ($q) use ($search) {
            $q->where('nama', 'like', '%' . $search . '%');
        });
    }

    if ($status) {
        $query->where('status', $status);
    }

    if ($tipe) {
        $query->where('tipe', $tipe);
    }

    $permintaan = $query->latest()->paginate(5);
    $pelanggans = Pelanggan::all();

    return view('petugas.pemutusan_sambungan', compact('permintaan', 'pelanggans'));
}


    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tipe' => 'required|string',
            'alasan' => 'required|string',
            'tanggal_pemutusan' => 'required|date',
        ]);

        PemutusanSambungan::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tipe' => $request->tipe,
            'alasan' => $request->alasan,
            'tanggal_pemutusan' => $request->tanggal_pemutusan,
            'status' => 'proses',
        ]);

        return redirect()->back()->with('success', 'Pemutusan sambungan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,proses,selesai,ditolak',
            'catatan' => 'nullable|string',
        ]);

        $permintaan = PemutusanSambungan::findOrFail($id);
        $permintaan->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->back()->with('success', 'Status pemutusan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $permintaan = PemutusanSambungan::findOrFail($id);
        $permintaan->delete();

        return redirect()->back()->with('success', 'Data pemutusan berhasil dihapus.');
    }
}
