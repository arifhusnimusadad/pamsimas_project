<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
{
    $tarifs = Tarif::orderBy('batas_bawah')->get();
    return view('admin.tarif', compact('tarifs'));
}

public function store(Request $request)
{
    $request->validate([
        'batas_bawah' => 'required|integer',
        'batas_atas' => 'required|integer',
        'tarif_per_m3' => 'required|integer',
        'biaya_beban' => 'required|integer',
    ]);

    Tarif::create($request->all());

    return redirect()->back()->with('success', 'Tarif berhasil ditambahkan.');
}

public function update(Request $request, $id)
{
    $request->validate([
        'batas_bawah' => 'required|integer',
        'batas_atas' => 'required|integer',
        'tarif_per_m3' => 'required|integer',
        'biaya_beban' => 'required|integer',
    ]);

    $tarif = Tarif::findOrFail($id);
    $tarif->update($request->all());

    return redirect()->back()->with('success', 'Tarif berhasil diperbarui.');
}

public function destroy($id)
{
    Tarif::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Tarif berhasil dihapus.');
}
}
