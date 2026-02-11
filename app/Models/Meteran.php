<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meteran extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'tanggal_catat',
        'meter_awal',
        'meter_akhir',
        'foto',
    ];

    protected $casts = [
        'tanggal_catat' => 'date',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function tagihan()
    {
        return $this->hasOne(Tagihan::class);
    }
}
