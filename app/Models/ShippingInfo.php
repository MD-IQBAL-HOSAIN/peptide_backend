<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingInfo extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'company_name',
        'address',
        'country',
        'city',
        'state',
        'zip_code',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
    
    /**
     * Get the user that owns the ShippingInfo
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
