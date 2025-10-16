<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatDSS extends Model
{
    use HasFactory;

    protected $table = 'riwayat_d_s_s_es';
    protected $guarded = ['id'];

    // Relasi RiwayatDSS ke DSS (Many-to-One)
    public function dss()
    {
        return $this->belongsTo(DSS::class, 'dss_id');
    }

    // Relasi RiwayatDSS ke User (pekebun) (Many-to-One)
    public function pekebun()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi RiwayatDSS ke PemetaanLahan (Many-to-One)
    public function pemetaanLahan()
    {
        return $this->belongsTo(PemetaanLahan::class, 'pemetaan_lahan_id');
    }
}
