<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentEvent extends Model
{
    protected $fillable = ['payment_id','event_type','payload','changed_by'];
    protected $casts = ['payload' => 'array'];
    public function payment() { return $this->belongsTo(Payment::class); }
}
