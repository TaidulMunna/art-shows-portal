<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Allows us to quickly add category names later
    protected $fillable = ['name']; 

    // Relationship: A category has many events
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}