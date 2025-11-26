<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Alimentación'],
            ['name' => 'Transporte'],
            ['name' => 'Entretenimiento'],
            ['name' => 'Salud'],
            ['name' => 'Educación'],
            ['name' => 'Ropa'],
            ['name' => 'Hogar'],
            ['name' => 'Otros'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
