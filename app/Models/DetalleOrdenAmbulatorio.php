<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetalleOrdenAmbulatorio extends Model
{
    use HasFactory;

    public function ordenAmbulatorio():HasOne {
        return $this->hasOne(OrdenAmbulatorio::class);
    }

    public function analises():HasMany  {
        
        return $this->hasMany(Analisis::class);
    }
}
