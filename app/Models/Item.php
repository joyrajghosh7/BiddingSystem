<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'starting_price', 'current_price',
        'buy_now_price', 'starts_at', 'ends_at', 'image_path', 'status'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->title) . '-' . Str::random(6);
            }
        });
    }

    public function bids()
    {
        return $this->hasMany(Bid::class)->latest();
    }

    // Highest bid amount (null if no bids)
    public function getHighestBidAttribute()
    {
        return $this->bids()->max('amount');
    }

    // The minimum allowed next bid (starting or higher than current/highest)
    public function getMinNextBidAttribute()
    {
        $base = $this->current_price ?? $this->starting_price;
        $highest = $this->highest_bid ?? $base;
        // You can add increments here (e.g., +1% or fixed)
        return max($base, $highest);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && (is_null($this->ends_at) || now()->lt($this->ends_at));
    }
}
