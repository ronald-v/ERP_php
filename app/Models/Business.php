<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $table = 'tbbusiness'; // ajusta si usas tabla
    protected $fillable = ['name', 'acronym', 'email'];
    public $timestamps = false;
}
