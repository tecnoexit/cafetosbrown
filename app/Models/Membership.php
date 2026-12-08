<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = ['user_id','plant_id','product_id','status','starts_at','ends_at','next_due_at','monthly_price_ars','cancelled_at'];
    protected $casts = ['starts_at'=>'datetime','ends_at'=>'datetime','next_due_at'=>'datetime','cancelled_at'=>'datetime','monthly_price_ars'=>'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function plant() { return $this->belongsTo(Plant::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function orders() { return $this->hasMany(Order::class); }
}
