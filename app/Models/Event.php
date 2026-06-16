<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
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