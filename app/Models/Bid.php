<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bid extends Model
{
    use HasFactory;

    // allow these fields to be mass assigned
    protected $fillable = [
        'item_id',
        'user_id',
        'bidder_name',
        'bidder_email',
        'amount',
        'ip_address',
    ];

    // relationships
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
