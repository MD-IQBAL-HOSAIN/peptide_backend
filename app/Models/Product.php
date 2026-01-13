<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'status',
        'description',
        'image',
        'price',
        'quantity',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    //for api image with url retrieve
    public function getImageAttribute($value): string | null
    {
        if (request()->is('api/*') && ! empty($value)) {
            return url($value);
        }
        return $value;
    }

    /**
     * Get the category that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all of the doses for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function doses()
    {
        return $this->hasMany(Dose::class);
    }

    /**
     * Get all of the carts for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Get all of the ProductDescriptions for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ProductDescriptions()
    {
        return $this->hasMany(ProductDescription::class);
    }

    /**
     * Relation with OrderDetails
     *
     * Get the order details for the product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Get all of the research type products for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function researchTypeProducts()
    {
        return $this->hasMany(ResearchTypeProduct::class);
    }
}
