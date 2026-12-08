<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantStatusHistory extends Model
{
    protected $fillable = ['plant_id','from_status','to_status','reason','order_id','changed_by'];
    public function plant() { return $this->belongsTo(Plant::class); }
    public function order() { return $this->belongsTo(Order::class); }
}
