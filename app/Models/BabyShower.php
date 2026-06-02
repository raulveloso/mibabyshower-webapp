<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BabyShower extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'slug', 'event_date', 'event_time', 'location', 
        'address', 'welcome_message', 'description', 'baby_name', 
        'due_date', 'baby_gender', 'status', 'main_image'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function gifts()
    {
        return $this->hasMany(Gift::class);
    }
}