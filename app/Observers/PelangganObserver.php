<?php

namespace App\Observers;

use App\Models\Pelanggan;

class PelangganObserver
{
    /**
     * Handle the Pelanggan "created" event.
     */
    public function created(Pelanggan $pelanggan): void
    {
        $pelanggan->update([
            'nomor_pelanggan' => 'PLG-' . str_pad($pelanggan->id, 5, '0', STR_PAD_LEFT),
        ]);
    }

    /**
     * Handle the Pelanggan "updated" event.
     */
    public function updated(Pelanggan $pelanggan): void
    {
        //
    }

    /**
     * Handle the Pelanggan "deleted" event.
     */
    public function deleted(Pelanggan $pelanggan): void
    {
        //
    }

    /**
     * Handle the Pelanggan "restored" event.
     */
    public function restored(Pelanggan $pelanggan): void
    {
        //
    }

    /**
     * Handle the Pelanggan "force deleted" event.
     */
    public function forceDeleted(Pelanggan $pelanggan): void
    {
        //
    }
}
