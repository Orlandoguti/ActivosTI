<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Interno extends Model
{
    protected $table = 'internos';
    protected $fillable = ['id','num_interno','cod_interno'];
    public $timestamps = false;
}
