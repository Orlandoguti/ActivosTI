<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Accesorio extends Model
{
    protected $fillable =[
        'id','idpersona','idcategoria','idestado','codigo','denominacion','descripcion','fecha_compra','fecha_garantia','imagen','idsede','condicion'
    ];
    public function categoria(){
        return $this->belongsTo('App\Categoria');
    }
    public function estado(){
        return $this->belongsTo('App\Estado');
    }    
}
