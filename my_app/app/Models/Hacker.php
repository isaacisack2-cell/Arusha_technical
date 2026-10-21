<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hacker extends Model
{
    protected $table = "hacker";
    protected $fillable = ['name','age','languages'];
}
