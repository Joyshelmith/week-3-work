<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Premium',
            'description' => 'Premium membership category'
        ]);

        Category::create([
            'name' => 'Basic',
            'description' => 'Basic membership category'
        ]);

        Category::create([
            'name' => 'Student',
            'description' => 'Student discount category'
        ]);
    }
}
