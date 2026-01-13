<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchTypeProduct extends Model
{
    protected $fillable = [
        'product_id',
        'research_type',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * Get the product that owns the ResearchTypeProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
