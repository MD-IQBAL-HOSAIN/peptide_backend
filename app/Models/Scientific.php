<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scientific extends Model
{
    protected $fillable = [
        'reference',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
