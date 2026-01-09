<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SubGrupo extends Model
{
    use HasFactory;

    public function analisis():HasOne {
        return$this->hasOne(Analisis::class);
    }

    public function examenes():HasMany {
        return $this->hasMany(Examen::class);
    }
}
