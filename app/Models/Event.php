<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 1. ADD THIS LINE

class Event extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'title', 
        'description', 
        'venue', 
        'event_date', 
        'user_id',
        'image_path'
    ];

    protected $casts = [
        'event_date' => 'datetime',
    ];

    public function organizer()
    {
        // Links the event to the user who posted it
        return $this->belongsTo(User::class, 'user_id');
    }
}