<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dispositivo extends Model
{
    protected $fillable =[
        'idsede','idcategoria','estado','fecha_baja','idestado','idred','codigo','color','modelo','marca','serial','descripcion','fecha_compra','fecha_asignacion','fecha_garantia','fecha_mantenimiento_proximo','imagen','condicion'
    ];
    public function categoria(){
        return $this->belongsTo('App\Categoria');
    }
    public function unidad(){
        return $this->belongsTo('App\Unidad');
    }
    public function tiempo(){
        return $this->belongsTo('App\Tiempo');
    }
    public function estado(){
        return $this->belongsTo('App\Estado');
    }
    
}
