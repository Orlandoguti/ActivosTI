<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BackupUsuario extends Model
{
    protected $table = 'backup_usuarios';

    protected $fillable = [
        'idbackup',
        'idpersona',
        'iddispositivo',
        'nombre_completo',
        'cargo',
        'area_departamento',
        'equipo_asignado',
        'correo_institucional',
        'numero_interno',
        'estado_backup',
        'observaciones',
    ];
}
