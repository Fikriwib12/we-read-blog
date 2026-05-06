<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Hiburan',
            'slug' => 'hiburan'
        ]);
        Category::create([
            'name' => 'Politics',
            'slug' => 'politic'
        ]);
    }
}
