<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranLog extends Model
{
    protected $fillable = [
        'tagihan_id', 'metode', 'bukti_transfer', 'tanggal_bayar', 'status_verifikasi',
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class,'tagihan_id');
    }
}
