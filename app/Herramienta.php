<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Herramienta extends Model
{
    protected $table = 'herramientas';
    //protected $primaryKey = 'id';
    protected $fillable = ['id','idpersona','idsistema','acceso_user','acceso_pass'];

    
}
