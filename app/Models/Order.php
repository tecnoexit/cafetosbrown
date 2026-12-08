<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id','type','status','subtotal_ars','shipping_ars','total_ars','delivery_method','plant_id','product_id','membership_id','notes'];
    protected $casts = ['subtotal_ars'=>'decimal:2','shipping_ars'=>'decimal:2','total_ars'=>'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function plant() { return $this->belongsTo(Plant::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function membership() { return $this->belongsTo(Membership::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function latestPayment() { return $this->hasOne(Payment::class)->latestOfMany(); }
    public function shippingRequest() { return $this->hasOne(ShippingRequest::class); }
    public function certificate() { return $this->hasOne(Certificate::class); }
}
