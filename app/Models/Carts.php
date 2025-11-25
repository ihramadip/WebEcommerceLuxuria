<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carts extends Model
{
    protected $fillable = [
        'user_id',
    ];

    //setiap cart dimiliki oleh satu user
    public function user ()
    {
        return $this->belongsTo(User::class);
    }

    // setiap cart bisa memili banyak item
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}
