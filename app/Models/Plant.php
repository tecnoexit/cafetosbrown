<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    protected $fillable = ['code','qr_token','category_id','product_id','name','variety','germination_date','description','image_url','photo_url','tracking_url','tracking_code','status','assigned_user_id','sold_user_id','reserved_until'];
    protected $casts = ['germination_date' => 'date', 'reserved_until' => 'datetime'];

    public function category() { return $this->belongsTo(Category::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function assignedUser() { return $this->belongsTo(User::class, 'assigned_user_id'); }
    public function soldUser() { return $this->belongsTo(User::class, 'sold_user_id'); }
    public function memberships() { return $this->hasMany(Membership::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function statusHistories() { return $this->hasMany(PlantStatusHistory::class); }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: $this->code;
    }
}
