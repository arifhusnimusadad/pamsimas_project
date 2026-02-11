<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keluhan;
use Illuminate\Support\Facades\Auth;

class PetugasKeluhanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil ID petugas sesuai guard 'petugas'
        $petugasId = Auth::guard('petugas')->id();

        $query = Keluhan::with('pelanggan')
            ->where('petugas_id', $petugasId); // ✅ Aman dan sesuai guard

        // Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan jenis keluhan atau nama pelanggan
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('jenis_keluhan', 'like', '%' . $request->search . '%')
                    ->orWhereHas('pelanggan', function ($q) use ($request) {
                        $q->where('nama', 'like', '%' . $request->search . '%');
                    });
            });
        }

        $keluhans = $query->orderBy('created_at', 'desc')->paginate(5);

        return view('petugas.keluhan_petugas', compact('keluhans'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
            'catatan_petugas' => 'nullable|string',
        ]);

        $keluhan = Keluhan::findOrFail($id);
        $keluhan->status = $request->status;
        $keluhan->catatan_petugas = $request->catatan_petugas;
        $keluhan->petugas_id = auth()->user()->id;
        $keluhan->save();

        return redirect()->back()->with('success', 'Keluhan berhasil diperbarui.');
    }
}
