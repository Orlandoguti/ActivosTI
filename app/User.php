<?php

namespace App;


use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{


    protected $fillable = [
        'id', 'email','condicion','idrol','idsede','imagen'
    ];

    public $timestamps = false;

    public function hasRole($role)
    {
        return $this->belongsTo(Rol::class, 'idrol'== $role);
    }

    public function persona()
    {
        return $this->hasOne(Persona::class, 'id');
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'idrol'); 
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class, 'idsede');
    }

}
