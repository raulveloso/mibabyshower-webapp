<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'gift_id', 'guest_id', 'quantity_reserved'
    ];

    public function gift()
    {
        return $this->belongsTo(Gift::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }
}