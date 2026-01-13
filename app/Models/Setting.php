<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // protected $guarded = ['id'];
    protected $fillable = [
        'logo',
        'mini_logo',
        'icon',
        'site_title',
        'app_name',
        'admin_name',
        'copyright',
        'contact',
        'email',
        'about'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    //for api image with url retrieve
    public function getLogoAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }
    public function getIconAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }
    public function getMiniLogoAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }
}
