<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    //protected $table = 'categorias';
    //protected $primaryKey = 'id';
    protected $fillable = ['nombre','descripcion','encargado','condicion','tipo'];

    public function dispositivos()
    {
        return $this->hasMany('App\Dispositivos');
    }
}
