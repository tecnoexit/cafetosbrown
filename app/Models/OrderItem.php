<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id','product_id','plant_id','quantity','unit_price_ars','total_ars'];
    protected $casts = ['unit_price_ars'=>'decimal:2','total_ars'=>'decimal:2'];
    public function order() { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function plant() { return $this->belongsTo(Plant::class); }
}
