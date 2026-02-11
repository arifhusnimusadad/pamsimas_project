<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran'; // <- penting!
    protected $fillable = ['jenis', 'nama', 'atas_nama', 'nomor_rekening'];
}
