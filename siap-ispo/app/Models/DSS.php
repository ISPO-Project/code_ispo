<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Pastikan semua model yang direlasikan diimpor di sini
use App\Models\KriteriaISPO;
use App\Models\User;
use App\Models\RiwayatDSS;

class DSS extends Model
{
    use HasFactory;

    protected $table = 'd_s_s_es';
    protected $guarded = ['id'];

    // Relasi DSS ke User (pekebun) (Many-to-One)
    public function pekebun()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi DSS ke KriteriaISPO (Many-to-One)
    public function kriteria()
    {
        return $this->belongsTo(KriteriaISPO::class, 'kriteria_ispo_id');
    }

    // Relasi DSS ke RiwayatDSS (One-to-One/One-to-Many)
    public function riwayat()
    {
        return $this->hasOne(RiwayatDSS::class, 'dss_id');
    }
}
