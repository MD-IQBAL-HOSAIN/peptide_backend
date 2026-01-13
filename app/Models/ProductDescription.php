<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductDescription extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'description',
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
        if (request()->is('api/*') && ! empty($value)) {
            return url($value);
        }
        return $value;
    }
    //for api image with url retrieve
    public function getImageTwoAttribute($value): string | null
    {
        if (request()->is('api/*') && ! empty($value)) {
            return url($value);
        }
        return $value;
    }
    //for api image with url retrieve
    public function getImageThreeAttribute($value): string | null
    {
        if (request()->is('api/*') && ! empty($value)) {
            return url($value);
        }
        return $value;
    }
    //for api image with url retrieve
    public function getImageFourAttribute($value): string | null
    {
        if (request()->is('api/*') && ! empty($value)) {
            return url($value);
        }
        return $value;
    }

    /**
     * Get the product that owns the ProductDescription
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
