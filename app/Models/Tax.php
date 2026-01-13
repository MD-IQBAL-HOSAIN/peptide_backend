<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    protected $fillable = [
        'tax'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
