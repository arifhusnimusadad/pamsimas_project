<?php

namespace App\Http\Controllers;

use App\Models\Meteran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PelangganHomeController extends Controller
{
    public function index()
    {
        $pelanggan = auth()->user()->pelanggan;

        // Ambil tagihan bulan ini
        $tagihanBulanIni = Tagihan::where('pelanggan_id', $pelanggan->id)
            ->whereMonth('tanggal_jatuh_tempo', now()->month)
            ->whereYear('tanggal_jatuh_tempo', now()->year)
            ->with('pembayaranLog')
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->first();

        if (!$tagihanBulanIni) {
            $tagihanBulanIni = Tagihan::where('pelanggan_id', $pelanggan->id)
                ->orderBy('tanggal_jatuh_tempo', 'desc')
                ->with('pembayaranLog')
                ->first();
        }
        if ($tagihanBulanIni) {
            $jatuhTempo = \Carbon\Carbon::parse($tagihanBulanIni->tanggal_jatuh_tempo);
            $tagihanBulanIni->is_terlambat = now()->gt($jatuhTempo) && $tagihanBulanIni->status !== 'sudah_dibayar';
        }


        // Ambil data untuk grafik pemakaian
        $dataPemakaian = Meteran::where('meterans.pelanggan_id', $pelanggan->id)
            ->join('tagihans', 'meterans.id', '=', 'tagihans.meteran_id')
            ->select(
                DB::raw('DATE_FORMAT(meterans.tanggal_catat, "%M %Y") as bulan'),
                DB::raw('SUM(tagihans.pemakaian) as total_pemakaian')
            )
            ->groupBy('bulan')
            ->orderBy('meterans.tanggal_catat', 'asc')
            ->get();


        return view('pelanggan.home', compact('pelanggan', 'tagihanBulanIni', 'dataPemakaian'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
        ]);

        $pelanggan = auth()->user()->pelanggan;

        $pelanggan->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        // Cek password lama
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Logout user
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Password berhasil diperbarui. Silakan login kembali.');
    }

    public function riwayatPemakaian()
    {
        $pelanggan = auth()->user()->pelanggan;

        $riwayat = Meteran::where('pelanggan_id', $pelanggan->id)
            ->with('tagihan')
            ->orderBy('tanggal_catat', 'asc')
            ->get();

        return view('pelanggan.riwayat_pemakaian', compact('pelanggan', 'riwayat'));
    }
}
