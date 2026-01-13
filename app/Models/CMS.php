<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CMS extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'feture_one',
        'feture_two',
        'feture_three',
        'feture_four',
        'feture_five',
        'feture_six',
        'feture_seven',
        'feture_eight',
        'feture_nine',
        'feture_ten',
        'image_one',
        'image_two',
        'image_three',
        'image_four',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    //for api image with url retrieve
    public function getImageOneAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }
    public function getImageTwoAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }
    public function getImageThreeAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }
    public function getImageFourAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }
}
