<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MuestraAnalisis extends Model
{
    use HasFactory;

    public function tipo_muestras():HasMany {
        return $this->hasMany(TipoMuestra::class);
    }
    
    public function detalleOrdenAmbulatorios():HasMany {
        return $this->hasMany(DetalleOrdenAmbulatorio::class);
    }

    public function ordenAmbulatorio():HasOne {
        return $this->hasOne(OrdenAmbulatorio::class);
    }

    public function user():HasOne {
        return $this->hasOne(User::class);
    }

    public function paciente():HasOne {
        return $this->hasOne(Paciente::class);
    }
}
