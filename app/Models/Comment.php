<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['content', 'event_id', 'user_id'];

    /**
     * Relationship back to the exhibition event.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relationship to the user who wrote the comment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}