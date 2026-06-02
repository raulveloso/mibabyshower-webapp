<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_shower_id', 'name', 'description', 'image', 'reference_link', 
        'requested_quantity', 'available_quantity', 'is_unique', 'category'
    ];

    public function babyShower()
    {
        return $this->belongsTo(BabyShower::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}