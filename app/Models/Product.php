<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id','name','slug','description','price_ars','billing_period','stock_type','stock_qty','requires_plant_assignment','image','is_active'];
    protected $casts = ['price_ars' => 'decimal:2', 'is_active' => 'boolean', 'requires_plant_assignment' => 'boolean'];

    public function category() { return $this->belongsTo(Category::class); }
    public function plants() { return $this->hasMany(Plant::class); }
    public function scopeActive($q) { return $q->where('is_active', true); }
}
