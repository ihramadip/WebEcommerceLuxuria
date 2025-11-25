<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_variant_id',
        'quantity',
    ];

    // setiap cart item terhubung ke satu product variant
    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    // setiap cart item terhubung ke satu cart
    public function cart()
    {
        return $this->belongsTo(Carts::class);
    }
}
