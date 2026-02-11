<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = [
        'user_id', 'nomor_pelanggan', 'nama', 'alamat', 'no_hp', 'status', 'petugas_id',
    ];

    // Relasi ke tabel users (pemilik akun pelanggan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke tabel users (petugas yang membina pelanggan)
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Relasi ke tabel meterans
    public function meterans()
    {
        return $this->hasMany(Meteran::class);
    }

    // Relasi ke meteran terakhir
    public function meteranTerakhir()
    {
        return $this->hasOne(Meteran::class)->latestOfMany('tanggal_catat');
    }

    // Relasi ke tabel tagihans
    public function tagihans()
    {
        return $this->hasMany(Tagihan::class);
    }

    // Relasi ke tabel keluhans
    public function keluhans()
    {
        return $this->hasMany(Keluhan::class);
    }

    // Relasi ke tabel permintaan sambungan
    public function permintaanSambungan()
    {
        return $this->hasOne(PermintaanSambungan::class);
    }

    // Relasi ke tabel pemutusan sambungan
    public function pemutusanSambungan()
    {
        return $this->hasOne(PemutusanSambungan::class);
    }
}
