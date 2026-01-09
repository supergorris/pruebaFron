<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Paciente extends Model
{
    use HasFactory;

    public function ordenAmbulatorios():HasMany {
        return $this->hasMany(OrdenAmbulatorio::class);
    }

    public function institucion():HasOne {
        return $this->hasOne(Institucion::class);
    }

    public function muestrasAnalisis():HasMany {
        return $this->hasMany(MuestraAnalisis::class);
    }
}
