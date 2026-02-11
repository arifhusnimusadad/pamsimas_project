<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
     protected $fillable = [
        'pelanggan_id', 'jenis_keluhan', 'deskripsi', 'foto', 'status', 'catatan_petugas', 'petugas_id'
    ];

    public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
}


}
