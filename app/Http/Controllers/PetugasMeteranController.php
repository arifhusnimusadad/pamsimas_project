<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meteran;
use App\Models\Pelanggan;
use Carbon\Carbon;
use App\Models\Tarif;
use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Illuminate\Support\Facades\Auth;
use PDF;

class PetugasMeteranController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $bulanIni = now()->format('Y-m');
        $bulanSebelumnya = now()->subMonth()->format('Y-m');
        $search = $request->input('search');

        $pelanggansQuery = Pelanggan::where('status', 'aktif')
            ->where('petugas_id', $user->id);

        if ($search) {
            $pelanggansQuery->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%$search%")
                    ->orWhere('alamat', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status == 'tercatat') {
                $pelanggansQuery->whereHas('meterans', function ($query) use ($bulanIni) {
                    $query->whereRaw("DATE_FORMAT(tanggal_catat, '%Y-%m') = ?", [$bulanIni]);
                });
            } elseif ($request->status == 'belum') {
                $pelanggansQuery->whereDoesntHave('meterans', function ($query) use ($bulanIni) {
                    $query->whereRaw("DATE_FORMAT(tanggal_catat, '%Y-%m') = ?", [$bulanIni]);
                });
            }
        }

        $pelanggans = $pelanggansQuery->get();

        foreach ($pelanggans as $p) {
            $p->meteran_bulan_ini = $p->meterans()
                ->whereRaw("DATE_FORMAT(tanggal_catat, '%Y-%m') = ?", [$bulanIni])
                ->orderByDesc('tanggal_catat')->first();

            $p->meteran_bulan_sebelumnya = $p->meterans()
                ->whereRaw("DATE_FORMAT(tanggal_catat, '%Y-%m') = ?", [$bulanSebelumnya])
                ->orderByDesc('tanggal_catat')->first();

            $p->status_pencatatan = $p->meteran_bulan_ini ? 'Tercatat' : 'Belum Tercatat';
        }

        return view('petugas.meter_air', compact('pelanggans', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'meter_awal' => 'required|numeric|min:0',
            'meter_akhir' => 'required|numeric|min:' . $request->meter_awal,
            'tanggal_catat' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pemakaian = $request->meter_akhir - $request->meter_awal;

        if ($pemakaian == 0) {
            $tarif = Tarif::where('batas_bawah', 0)->where('batas_atas', 0)->first();
            $biaya_beban = $tarif ? $tarif->biaya_beban : 0;
            $biaya = $biaya_beban;
        } else {
            $tarif = Tarif::where('batas_bawah', '<=', $pemakaian)
                ->where('batas_atas', '>=', $pemakaian)
                ->first();

            $biaya_beban = $tarif ? $tarif->biaya_beban : 0;
            $biaya = $tarif ? ($pemakaian * $tarif->tarif_per_m3) + $biaya_beban : 0;
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('meteran', 'public');
        }

        $meteran = Meteran::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tanggal_catat' => $request->tanggal_catat,
            'meter_awal' => $request->meter_awal,
            'meter_akhir' => $request->meter_akhir,
            'foto' => $fotoPath,
        ]);

        Tagihan::create([
            'pelanggan_id' => $request->pelanggan_id,
            'meteran_id' => $meteran->id,
            'bulan' => Carbon::now()->format('Y-m'),
            'pemakaian' => $pemakaian,
            'biaya' => $biaya,
            'biaya_beban' => $biaya_beban,
            'status' => 'belum_dibayar',
            'tanggal_jatuh_tempo' => Carbon::parse($request->tanggal_catat)->addMonth()->setDay(10)->startOfDay(),
            'petugas_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Pencatatan meter berhasil disimpan!');
    }

    public function riwayatMeter($pelanggan_id)
    {
        $pelanggan = Pelanggan::findOrFail($pelanggan_id);
        $riwayat = Meteran::where('pelanggan_id', $pelanggan_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.riwayat_meteran', compact('pelanggan', 'riwayat'));
    }

    public function getMeterAkhir($pelanggan_id)
    {
        $lastMeteran = Meteran::where('pelanggan_id', $pelanggan_id)
            ->orderByDesc('tanggal_catat')
            ->first();

        return response()->json([
            'meter_akhir_terakhir' => $lastMeteran ? $lastMeteran->meter_akhir : 0
        ]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'meter_akhir' => 'required|integer|min:0|max:99999',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $meteran = Meteran::findOrFail($id);

        if ($meteran->tanggal_catat->format('Y-m') !== now()->format('Y-m')) {
            return redirect()->back()->with('error', 'Hanya catatan bulan ini yang bisa diupdate.');
        }

        if ($request->meter_akhir < $meteran->meter_awal) {
            return back()->with('error', 'Meter akhir tidak boleh lebih kecil dari meter awal.');
        }

        $pemakaian = $request->meter_akhir - $meteran->meter_awal;

        if ($pemakaian == 0) {
            $tarif = Tarif::where('batas_bawah', 0)->where('batas_atas', 0)->first();
            $biaya_beban = $tarif ? $tarif->biaya_beban : 0;
            $biaya = $biaya_beban;
        } else {
            $tarif = Tarif::where('batas_bawah', '<=', $pemakaian)
                ->where('batas_atas', '>=', $pemakaian)
                ->first();

            $biaya_beban = $tarif ? $tarif->biaya_beban : 0;
            $biaya = $tarif ? ($pemakaian * $tarif->tarif_per_m3) + $biaya_beban : 0;
        }

        $dataUpdate = [
            'meter_akhir' => $request->meter_akhir,
        ];

        if ($request->hasFile('foto')) {
            $dataUpdate['foto'] = $request->file('foto')->store('meteran', 'public');
        }

        $meteran->update($dataUpdate);

        $tagihan = Tagihan::where('meteran_id', $meteran->id)->first();

        if ($tagihan) {
            $tanggal_jatuh_tempo = Carbon::parse($meteran->tanggal_catat)->addMonth()->day(10);

            $tagihan->update([
                'pemakaian' => $pemakaian,
                'biaya' => $biaya,
                'biaya_beban' => $biaya_beban,
                'tanggal_jatuh_tempo' => $tanggal_jatuh_tempo,
            ]);
        }

        return redirect()->back()->with('success', 'Catatan meteran berhasil diperbarui.');
    }

    public function exportPDF($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $riwayat = $pelanggan->meterans()->orderByDesc('created_at')->get();

        $pdf = PDF::loadView('exports.riwayat_pdf', compact('pelanggan', 'riwayat'));
        return $pdf->download('riwayat_meteran_' . $pelanggan->nama . '.pdf');
    }
}
