<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
     protected $fillable = [
        'batas_bawah', 'batas_atas', 'tarif_per_m3', 'biaya_beban',
    ];
}
