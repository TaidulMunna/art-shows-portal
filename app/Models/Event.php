<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    // Mass assignment protection bypass rules
    protected $fillable = [
        'title', 
        'description', 
        'venue', 
        'event_date', 
        'category_id', 
        'image', 
        'user_id'
    ];

    /**
     * Relationship with the Category model.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship with the Comment model.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Relationship with the User model (Creator of the event).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}