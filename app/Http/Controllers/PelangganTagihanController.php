<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use App\Models\Tagihan;
use App\Models\PembayaranLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class PelangganTagihanController extends Controller
{
    public function index()
    {
        $user = Auth::guard('pelanggan')->user();
        $pelangganId = $user->pelanggan->id;

        // Ambil tagihan yang belum dibayar atau tertunggak (apapun tanggalnya)
        $tagihanBulanIni = Tagihan::where('pelanggan_id', $pelangganId)
            ->whereMonth('tanggal_jatuh_tempo', now()->month)
            ->whereYear('tanggal_jatuh_tempo', now()->year)
            ->orderBy('tanggal_jatuh_tempo', 'desc')
            ->with('pembayaranLog')
            ->first();

        if (!$tagihanBulanIni) {
            $tagihanBulanIni = Tagihan::where('pelanggan_id', $pelangganId)
                ->orderBy('tanggal_jatuh_tempo', 'desc')
                ->with('pembayaranLog')
                ->first();
        }


        // Ambil 3 riwayat pembayaran terbaru
        $riwayats = PembayaranLog::whereHas('tagihan', function ($query) use ($pelangganId) {
            $query->where('pelanggan_id', $pelangganId);
        })->with('tagihan')->orderBy('tanggal_bayar', 'desc')->take(3)->get();

        // Tandai semua tagihan sebagai sudah dibaca
        Tagihan::where('pelanggan_id', $pelangganId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('pelanggan.tagihan', compact('tagihanBulanIni', 'riwayats'));
    }


    public function show($id)
    {
        $tagihan = Tagihan::with('pembayaranLog', 'pelanggan', 'meteran')->findOrFail($id);
        $metodePembayaran = MetodePembayaran::all()->groupBy('jenis');

        return view('pelanggan.tagihan_detail', compact('tagihan', 'metodePembayaran'));
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode' => 'required|string',
            'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'bukti_transfer.image' => 'File bukti harus berupa gambar.',
            'bukti_transfer.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'bukti_transfer.max' => 'Ukuran maksimal bukti transfer 2MB.',
        ]);

        $tagihan = Tagihan::findOrFail($id);

        // Cek kalau sudah terverifikasi tidak bisa bayar lagi
        if ($tagihan->pembayaranLog && $tagihan->pembayaranLog->status_verifikasi == 'terverifikasi') {
            return redirect()->back()->with('error', 'Tagihan ini sudah dibayar.');
        }

        // Jika ada pembayaran ditolak, hapus agar bisa input baru
        if ($tagihan->pembayaranLog && $tagihan->pembayaranLog->status_verifikasi == 'ditolak') {
            $tagihan->pembayaranLog->delete();
        }

        $pembayaran = new PembayaranLog();
        $pembayaran->tagihan_id = $tagihan->id;
        $pembayaran->metode = $request->metode;
        $pembayaran->tanggal_bayar = now();
        $pembayaran->status_verifikasi = 'pending';

        if ($request->metode !== 'cash') {
            if ($request->hasFile('bukti_transfer')) {
                $bukti = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
                $pembayaran->bukti_transfer = $bukti;
            }
        }

        $pembayaran->save();

        return redirect()->route('pelanggan.tagihan.verifikasi');
    }


    public function verifikasi()
    {
        $user = Auth::guard('pelanggan')->user();
        $pelangganId = $user->pelanggan->id;

        // Ambil tagihan terbaru dengan relasi pembayaranLog
        $tagihan = Tagihan::where('pelanggan_id', $pelangganId)
            ->with('pembayaranLog')
            ->latest()
            ->first();

        return view('pelanggan.pembayaran_verifikasi', compact('tagihan'));
    }


    public function riwayat(Request $request)
    {
        $user = Auth::guard('pelanggan')->user();
        $pelangganId = $user->pelanggan->id;

        $query = PembayaranLog::with('tagihan')
            ->whereHas('tagihan', function ($q) use ($pelangganId) {
                $q->where('pelanggan_id', $pelangganId);
            });

        if ($request->status) {
            if ($request->status == 'Lunas') {
                $query->whereHas('tagihan', function ($q) {
                    $q->where('status', 'dibayar');
                });
            } elseif ($request->status == 'Belum Lunas') {
                $query->whereHas('tagihan', function ($q) {
                    $q->where('status', 'belum_dibayar');
                });
            } elseif ($request->status == 'Tertunggak') {
                $query->whereHas('tagihan', function ($q) {
                    $q->where('status', 'tertunggak');
                });
            }
        }

        if ($request->tahun) {
            $query->whereHas('tagihan', function ($q) use ($request) {
                $q->whereYear('tanggal_jatuh_tempo', $request->tahun);
            });
        }

        $riwayats = $query->latest()->paginate(10);

        $availableYears = PembayaranLog::whereHas('tagihan', function ($q) use ($pelangganId) {
            $q->where('pelanggan_id', $pelangganId);
        })->get()->pluck('tagihan.tanggal_jatuh_tempo')
            ->map(function ($date) {
                return \Carbon\Carbon::parse($date)->year;
            })->unique()->sortDesc()->values();

        return view('pelanggan.tagihan_riwayat', compact('riwayats', 'availableYears'));
    }

    public function exportpembayaranPDF($tahun)
    {
        $user = Auth::guard('pelanggan')->user();

        // Ambil pelanggan manual
        $pelanggan = \App\Models\Pelanggan::where('user_id', $user->id)->first();

        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $pelangganId = $pelanggan->id;

        $riwayats = PembayaranLog::with('tagihan.meteran') // HARUS dipanggil relasi meteran
            ->whereHas('tagihan', function ($query) use ($pelangganId, $tahun) {
                $query->where('pelanggan_id', $pelangganId)
                    ->whereYear('tanggal_jatuh_tempo', $tahun);
            })
            ->orderBy('tanggal_bayar', 'asc')
            ->get();


        if ($riwayats->isEmpty()) {
            return redirect()->back()->with('error', 'Data pembayaran tahun ini tidak ditemukan.');
        }

        // Kirim data pelanggan ke view
        $pdf = PDF::loadView('exports.pdf_bukti_pembayaran', [
            'riwayats' => $riwayats,
            'tahun' => $tahun,
            'pelanggan' => $pelanggan
        ]);


        return $pdf->download('bukti_pembayaran_' . $tahun . '.pdf');
    }

    public function downloadSinglePDF($id)
    {
        $user = Auth::guard('pelanggan')->user();

        $pembayaran = PembayaranLog::with('tagihan.pelanggan')
            ->where('id', $id)
            ->whereHas('tagihan', function ($q) use ($user) {
                $q->where('pelanggan_id', $user->pelanggan->id);
            })
            ->firstOrFail();

        if ($pembayaran->status_verifikasi !== 'terverifikasi') {
            return redirect()->back()->with('error', 'Pembayaran belum diverifikasi.');
        }

        $pdf = PDF::loadView('exports.pdf_pembayaran_satu', [
            'pembayaran' => $pembayaran
        ]);

        return $pdf->download('pembayaran_' . $pembayaran->id . '.pdf');
    }
}
