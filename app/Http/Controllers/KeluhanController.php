<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KeluhanController extends Controller
{
    // Menampilkan form dan riwayat keluhan
    public function index()
    {
        $keluhans = Keluhan::where('pelanggan_id', Auth::user()->pelanggan->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pelanggan.keluhan', compact('keluhans'));
    }

    // Menyimpan keluhan baru
    public function store(Request $request)
    {
        $request->validate([
            'jenis_keluhan' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('keluhan_foto', 'public');
        }

        Keluhan::create([
            'pelanggan_id' => Auth::user()->pelanggan->id,
            'petugas_id'   => Auth::user()->pelanggan->petugas_id, // ← ambil dari relasi pelanggan
            'jenis_keluhan' => $request->jenis_keluhan,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoPath,
            'status' => 'pending',
        ]);


        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil dikirim.');
    }
}
