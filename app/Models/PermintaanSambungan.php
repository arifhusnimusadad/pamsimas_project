<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanSambungan extends Model
{
    protected $fillable = [
        'pelanggan_id', 'alasan', 'status',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
