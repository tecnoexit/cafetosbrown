<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id','provider','provider_ref','status','amount_ars','receipt_path','paid_at','raw_payload','confirmed_by','admin_note'];
    protected $casts = ['amount_ars'=>'decimal:2','paid_at'=>'datetime','raw_payload'=>'array'];
    public function order() { return $this->belongsTo(Order::class); }
    public function confirmer() { return $this->belongsTo(User::class, 'confirmed_by'); }
}
