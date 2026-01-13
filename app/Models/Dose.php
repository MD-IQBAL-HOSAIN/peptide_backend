<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dose extends Model
{
      protected $fillable = [
        'product_id',
        'image',
        'mg',
        'price',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

     //for api image with url retrieve
    public function getImageAttribute($value): string | null
    {
        if (request()->is('api/*') && !empty($value)) {
            return url($value);
        }
        return $value;
    }

    /**
     * Get the product that owns the Dose
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get all of the carts for the Dose
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}
