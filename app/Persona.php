<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = ['id','idaccesorios','idherramientast','nombre','num_documento','fecha_ingreso','cargo','ceco','jerarquia','celular','direccion','interno'];

    public function user()
    {
        return $this->hasOne('App\User', 'id');
    }

    public function dispositivos()
    {
        return $this->belongsToMany('App\Dispositivo', 'dispositivo_persona', 'persona_id', 'dispositivo_id')
            ->withPivot('fecha_asignacion', 'fecha_desasignacion')
            ->withTimestamps();
    }

    public function herramientas()
    {
        return $this->belongsToMany('App\Herramienta', 'herramienta_persona', 'persona_id', 'herramienta_id')
            ->withPivot('fecha_asignacion', 'fecha_desasignacion')
            ->withTimestamps();
    }

    public function accesorios()
    {
        return $this->belongsToMany('App\Accesorio', 'accesorio_persona', 'persona_id', 'accesorio_id')
            ->withPivot('fecha_asignacion', 'fecha_desasignacion')
            ->withTimestamps();
    }
}
