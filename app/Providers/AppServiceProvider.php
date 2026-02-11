<?php

namespace App\Providers;

use App\Models\Keluhan;
use App\Models\Tagihan;
use App\Observers\PelangganObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Pelanggan;
use App\Models\PembayaranLog;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Pelanggan::observe(PelangganObserver::class);
        // View composer untuk petugas tertentu
        View::composer('petugas.*', function ($view) {
            if (auth()->check() && auth()->user()->role === 'petugas') {
                $petugasId = auth()->id();

                $jumlahKeluhanBaru = Keluhan::where('status', 'pending')
                    ->where('petugas_id', $petugasId)
                    ->count();

                $view->with('jumlahKeluhanBaru', $jumlahKeluhanBaru);
            }
        });

        // View composer untuk pelanggan
        View::composer('pelanggan.*', function ($view) {
            if (auth()->check() && auth()->user()->role === 'pelanggan') {
                $pelangganId = auth()->user()->pelanggan->id;

                // Hitung keluhan belum selesai
                $jumlahKeluhanSaya = Keluhan::where('pelanggan_id', $pelangganId)
                    ->where('status', '!=', 'selesai')
                    ->count();

                // Hitung tagihan belum dibaca
                $jumlahTagihanBaru = Tagihan::where('pelanggan_id', $pelangganId)
                    ->where('is_read', false)
                    ->count();

                $view->with([
                    'jumlahKeluhanSaya' => $jumlahKeluhanSaya,
                    'jumlahTagihanBaru' => $jumlahTagihanBaru,
                ]);
            }
        });
        View::composer('*', function ($view) {
            $pendingPembayaran = PembayaranLog::where('status_verifikasi', 'pending')->count();
            $view->with('pendingPembayaran', $pendingPembayaran);
        });
        Paginator::useTailwind();
    }
}
