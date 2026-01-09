<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrdenAmbulatorio extends Model
{
    use HasFactory;

    //relacion uno a muchos
    public function detalleOrdenAmbulatorios():HasMany {
        return $this->hasMany(DetalleOrdenAmbulatorio::class);
    }

    public function paciente():HasOne {
        return $this->hasOne(Paciente::class);
    }

    public function user():HasOne {
        return $this->hasOne(User::class);
    }
}
