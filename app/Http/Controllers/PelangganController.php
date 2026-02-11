<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
     public function index()
    {
        $pelanggans = Pelanggan::with('user')->get();
        return view('admin.pelanggan', compact('pelanggans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->status = $request->status;
        $pelanggan->save();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Status berhasil diubah');
    }
}
