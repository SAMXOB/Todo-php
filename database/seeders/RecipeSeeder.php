<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Recipe;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recipes = [
            [
                'title' => 'Ensalada Mediterránea',
                'description' => 'Fresca y saludable con vegetales y aceite de oliva',
                'ingredients' => "2 tomates\n1 pepino\nAceite de oliva\nQueso feta\nAceitunas negras\nSal\nOrégano",
                'instructions' => "1. Cortar vegetales\n2. Mezclar todo en bol\n3. Aliñar con aceite y sal\n4. Añadir queso y aceitunas",
                'meal_type' => 'almuerzo',
                'cuisine_type' => 'mediterránea',
                'difficulty' => 'fácil',
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 0,
                'servings' => 2,
                'tags' => 'saludable, rápida',
                'is_public' => true,
            ],
            [
                'title' => 'Tacos de Pollo',
                'description' => 'Clásicos tacos con pollo sazonado',
                'ingredients' => "300g pollo\nTortillas de maíz\n1 cebolla\nCilantro\nSal\nComino\nLima",
                'instructions' => "1. Cocinar pollo con especias\n2. Calentar tortillas\n3. Servir con cebolla y cilantro\n4. Exprimir lima",
                'meal_type' => 'cena',
                'cuisine_type' => 'mexicana',
                'difficulty' => 'fácil',
                'prep_time_minutes' => 15,
                'cook_time_minutes' => 15,
                'servings' => 3,
                'tags' => 'tradicional',
                'is_public' => true,
            ],
            [
                'title' => 'Pasta Alfredo',
                'description' => 'Cremosa salsa alfredo con queso parmesano',
                'ingredients' => "200g pasta\nMantequilla\nCrema\nQueso parmesano\nAjo\nSal\nPimienta",
                'instructions' => "1. Hervir pasta\n2. Preparar salsa con mantequilla y crema\n3. Añadir parmesano y ajo\n4. Mezclar con pasta",
                'meal_type' => 'almuerzo',
                'cuisine_type' => 'italiana',
                'difficulty' => 'media',
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 12,
                'servings' => 2,
                'tags' => 'cremosa',
                'is_public' => true,
            ],
            [
                'title' => 'Smoothie Verde',
                'description' => 'Bebida detox energizante',
                'ingredients' => "Espinacas\n1 manzana\nMedio plátano\nAgua\nJugo de limón",
                'instructions' => "1. Licuar todos los ingredientes\n2. Servir frío",
                'meal_type' => 'desayuno',
                'cuisine_type' => 'fusión',
                'difficulty' => 'fácil',
                'prep_time_minutes' => 5,
                'cook_time_minutes' => 0,
                'servings' => 1,
                'tags' => 'saludable, bebida',
                'is_public' => true,
            ],
            [
                'title' => 'Brownies de Chocolate',
                'description' => 'Postre húmedo y delicioso',
                'ingredients' => "Harina\nAzúcar\nCacao en polvo\nHuevos\nMantequilla\nChocolate amargo",
                'instructions' => "1. Mezclar secos\n2. Añadir huevos y mantequilla\n3. Hornear 25 min a 180°C",
                'meal_type' => 'postre',
                'cuisine_type' => 'americana',
                'difficulty' => 'media',
                'prep_time_minutes' => 15,
                'cook_time_minutes' => 25,
                'servings' => 8,
                'tags' => 'dulce',
                'is_public' => true,
            ],
            [
                'title' => 'Sopa de Lentejas',
                'description' => 'Reconfortante y nutritiva',
                'ingredients' => "Lentejas\nZanahoria\nCebolla\nApio\nAceite\nTomate\nAgua\nSal",
                'instructions' => "1. Sofreír vegetales\n2. Añadir lentejas y agua\n3. Cocinar hasta tiernas",
                'meal_type' => 'cena',
                'cuisine_type' => 'hogareña',
                'difficulty' => 'fácil',
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 35,
                'servings' => 4,
                'tags' => 'saludable, reconfortante',
                'is_public' => true,
            ],
        ];

        foreach($recipes as $r){
            Recipe::create($r);
        }
    }
}
