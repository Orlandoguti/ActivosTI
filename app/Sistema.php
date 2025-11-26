<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sistema extends Model
{
    protected $table = 'sistemas';
    protected $fillable = ['id','nombre','acceso_link'];
    public $timestamps = false;
}
