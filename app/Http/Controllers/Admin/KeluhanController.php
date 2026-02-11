<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    public function index()
    {
        $keluhans = Keluhan::with('pelanggan')->latest()->get();
        return view('admin.keluhan', compact('keluhans'));
    }

    public function edit($id)
    {
        $keluhan = Keluhan::with('pelanggan')->findOrFail($id);
        return view('admin.keluhan_edit', compact('keluhan'));
    }

    public function update(Request $request, $id)
    {
        $keluhan = Keluhan::findOrFail($id);

        $request->validate([
            'status' => 'required',
            'catatan_petugas' => 'nullable|string',
        ]);

        $keluhan->update([
            'status' => $request->status,
            'catatan_petugas' => $request->catatan_petugas,
        ]);

        return redirect()->route('admin.keluhan')->with('success', 'Keluhan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $keluhan = Keluhan::findOrFail($id);
        $keluhan->delete();

        return redirect()->route('admin.keluhan')->with('success', 'Keluhan berhasil dihapus.');
    }
}
