<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetalleOrdenHospitalario extends Model
{
    use HasFactory;

    public function ordenHospitalario():HasOne {
        return $this->hasOne(OrdenHospitalario::class);
    }

    public function analisis():HasMany  {
        
        return $this->hasMany(Analisis::class);
    }
}
