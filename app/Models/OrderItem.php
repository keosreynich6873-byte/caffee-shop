<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'size', 'sugar_level',
        'ice_level', 'toppings', 'quantity', 'unit_price'
    ];

    protected $casts = [
        'toppings' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}