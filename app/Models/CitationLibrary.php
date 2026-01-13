<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitationLibrary extends Model
{
    protected $fillable = [
        'code',
        'title',
        'subtitle',
        'serial_no',
        'button_text',
        'year',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

     protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
