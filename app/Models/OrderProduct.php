<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    protected $table = 'order_product';

    protected $fillable = [
        'order_id','product_id','quantity','unit_price','subtotal'
    ];

    protected $casts = [
        'quantity'   => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
    ];

    public function order()   { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }

    // اختياري: احسب subtotal تلقائيًا
    protected static function booted()
    {
        static::saving(function ($op) {
            $op->subtotal = $op->quantity * $op->unit_price;
        });
    }
}
