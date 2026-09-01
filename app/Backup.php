<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    protected $table = 'backups';

    protected $fillable = [
        'idsede',
        'idresponsable',
        'fecha_backup',
        'tipo_backup',
        'medio_almacenamiento',
        'ruta_ubicacion',
        'tamano_backup',
        'estado',
        'observaciones',
    ];

    public function usuarios()
    {
        return $this->hasMany(BackupUsuario::class, 'idbackup');
    }
}
