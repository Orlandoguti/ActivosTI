<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    protected $table = 'sedes';
    protected $fillable = ['id','nombre'];
    public $timestamps = false;

    public function users()
    {
        return $this->hasMany(User::class, 'idsede');
    }
}
