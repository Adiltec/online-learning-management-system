<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = ['percent', 'passed'];

    protected $casts = ['passed' => 'boolean'];
}
