<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PemutusanSambungan extends Model
{
      

    protected $table = 'pemutusan_sambungans';

    protected $fillable = [
        'pelanggan_id',
        'tipe',
        'alasan',
        'tanggal_pemutusan',
        'status',
        'catatan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
