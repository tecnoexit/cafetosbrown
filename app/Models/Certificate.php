<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['user_id','plant_id','order_id','type','certificate_number','pdf_path','qr_value','issued_at','payload_snapshot','issued_by'];
    protected $casts = ['issued_at'=>'datetime','payload_snapshot'=>'array'];
    public function user() { return $this->belongsTo(User::class); }
    public function plant() { return $this->belongsTo(Plant::class); }
    public function order() { return $this->belongsTo(Order::class); }
}
