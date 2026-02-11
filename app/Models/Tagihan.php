<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $fillable = [
        'pelanggan_id', 'meteran_id', 'pemakaian', 'biaya', 'biaya_beban',
        'status', 'bulan', 'tanggal_jatuh_tempo', 'petugas_id',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function meteran()
    {
        return $this->belongsTo(Meteran::class);
    }
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
    // Tagihan.php
public function pembayaranLog()
{
    return $this->hasOne(PembayaranLog::class, 'tagihan_id');
}
// Tagihan.php
public function pembayaranLogTerakhir()
{
    return $this->hasOne(PembayaranLog::class, 'tagihan_id')->latestOfMany();
}


    
}

 