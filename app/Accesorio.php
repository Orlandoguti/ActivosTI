<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Accesorio extends Model
{
    protected $fillable =[
        'id','idpersona','idcategoria','codigo','descripcion','fecha_compra','fecha_garantia','imagen'
    ];
    public function categoria(){
        return $this->belongsTo('App\Categoria');
    }    
}
