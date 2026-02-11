<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PemutusanSambungan;
use Illuminate\Http\Request;

class PemutusanController extends Controller
{
    public function index()
    {
        $pemutusans = PemutusanSambungan::with('pelanggan')->latest()->get();
        return view('admin.pemutusan', compact('pemutusans'));
    }

    public function edit($id)
    {
        $pemutusan = PemutusanSambungan::with('pelanggan')->findOrFail($id);
        return view('admin.pemutusan_edit', compact('pemutusan'));
    }

    public function update(Request $request, $id)
    {
        $pemutusan = PemutusanSambungan::findOrFail($id);

       $request->validate([
    'status' => 'required|in:pending,proses,selesai',
]);


        $pemutusan->update([
            'status' => $request->status,

        ]);

        return redirect()->route('admin.pemutusan')->with('success', 'Data pemutusan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pemutusan = PemutusanSambungan::findOrFail($id);
        $pemutusan->delete();

        return redirect()->route('admin.pemutusan')->with('success', 'Data pemutusan berhasil dihapus.');
    }
}

