<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Hanya perlu DSS
use App\Models\DSS;

class KriteriaISPO extends Model
{
    use HasFactory;

    protected $table = 'kriteria_ispo';
    protected $guarded = ['id'];

    // Relasi KriteriaISPO ke DSS (One-to-Many)
    public function dsses()
    {
        return $this->hasMany(DSS::class, 'kriteria_ispo_id');
    }
}
