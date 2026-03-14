<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
<<<<<<< HEAD

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
=======
}
>>>>>>> b736a187851d559d64353bd669e0462417ada587
