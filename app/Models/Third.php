<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Third extends Model
{
    protected $table = 'tbtercero';
    protected $guarded = []; // o especifica fillable según campos
    public $timestamps = false;
}
