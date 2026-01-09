<?php

namespace App\Business;

use App\Models\User;

class AbilitiesResolver {

    public static function resolve(User $user, $permission)
    {
        if ($user->role == 'admin') {
            return static::resolveClientAbilities($permission);
        }
    }


    public static function resolveClientAbilities($permission){
        return match ($permission) {
            'permissionAll' => [
                'paciente:create',
                'paciente:show',
                'paciente:edit',
                'paciente:delete',
                'institucion:create',
                'institucion:show',
                'institucion:edit',
                'institucion:delete',
                'analisis:create',
                'analisis:show',
                'analisis:edit',
                'analisis:delete',
                'examen:create',
                'examen:show',
                'examen:edit',
                'examen:delete',
                'muestra:create',
                'muestra:show',
                'muestra:edit',
                'muestra:delete',
                'subgrupo:create',
                'subgrupo:show',
                'subgrupo:edit',
                'subgrupo:delete',
                'orden:create',
                'orden:show',
                'orden:edit',
                'orden:delete',
                'detalleOrden:create',
                'detalleOrden:show',
                'detalleOrden:edit',
                'detalleOrden:delete',
            ],
            default => [
                'establishment:show',
                'orders:create'
            ],
        };

    }

}