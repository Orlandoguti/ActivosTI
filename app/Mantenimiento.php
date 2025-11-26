<?php
 
namespace App;
 
use Illuminate\Database\Eloquent\Model;
 
class Mantenimiento extends Model
{
    protected $table = 'mantenimientos';
    
    protected $primaryKey = 'id';
    
    public $timestamps = true;
    
    protected $fillable = [
        'iddispositivo',
        'idpersona',
        'idusuario',
        'tipo_mantenimiento',
        'estado_inicial',
        'mantenimiento_preventivo',
        'mantenimiento_correctivo',
        'observaciones_tecnicas',
        'recomendaciones',
        'estado_final',
        'fecha_mantenimiento',
        'fecha_mantenimiento_proximo',
        'estado'
    ];
    
    protected $guarded = [
        
    ];

    public function dispositivo()
    {
        return $this->belongsTo('App\Dispositivo', 'iddispositivo');
    }

    public function persona()
    {
        return $this->belongsTo('App\Persona', 'idpersona');
    }
}