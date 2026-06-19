<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; 

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Insert sample art genres
        Category::create(['name' => 'Painting']);
        Category::create(['name' => 'Sculpture']);
        Category::create(['name' => 'Photography']);
        Category::create(['name' => 'Digital Art']);
    }
}
