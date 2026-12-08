<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRequest extends Model
{
    protected $fillable = ['order_id','user_id','plant_id','method','status','recipient_name','phone','address_line','city','province','postal_code','country','shipping_cost_ars','tracking_code','notes'];
    protected $casts = ['shipping_cost_ars'=>'decimal:2'];
    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function plant() { return $this->belongsTo(Plant::class); }
}
