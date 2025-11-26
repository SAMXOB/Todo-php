<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Note;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notes = [
            [
                'title' => 'Ideas para el proyecto',
                'content' => "- Implementar sistema de notificaciones\n- Agregar dashboard de estadísticas\n- Mejorar diseño responsive\n- Añadir modo oscuro",
                'category' => 'Trabajo',
                'color' => '#3B82F6',
                'is_pinned' => true,
            ],
            [
                'title' => 'Lista de compras',
                'content' => "• Leche\n• Pan integral\n• Frutas (manzanas, plátanos)\n• Verduras\n• Arroz\n• Pasta\n• Huevos",
                'category' => 'Personal',
                'color' => '#10B981',
                'is_pinned' => false,
            ],
            [
                'title' => 'Recordatorios importantes',
                'content' => "📌 Reunión con el equipo el viernes\n📌 Entregar informe mensual\n📌 Revisar correos pendientes\n📌 Llamar al médico para cita",
                'category' => 'Recordatorios',
                'color' => '#F59E0B',
                'is_pinned' => true,
            ],
            [
                'title' => 'Metas del mes',
                'content' => "✓ Completar curso de Laravel\n✓ Hacer ejercicio 3 veces por semana\n○ Leer 2 libros\n○ Ahorrar $500\n○ Organizar escritorio",
                'category' => 'Personal',
                'color' => '#8B5CF6',
                'is_pinned' => false,
            ],
            [
                'title' => 'Receta de galletas',
                'content' => "Ingredientes:\n- 2 tazas de harina\n- 1 taza de azúcar\n- 1/2 taza de mantequilla\n- 2 huevos\n- 1 cucharadita de vainilla\n\nHornear a 180°C por 12 minutos",
                'category' => 'Cocina',
                'color' => '#EC4899',
                'is_pinned' => false,
            ],
            [
                'title' => 'Películas por ver',
                'content' => "🎬 The Shawshank Redemption\n🎬 Inception\n🎬 The Dark Knight\n🎬 Pulp Fiction\n🎬 Forrest Gump",
                'category' => 'Entretenimiento',
                'color' => '#EF4444',
                'is_pinned' => false,
            ],
            [
                'title' => 'Frases motivacionales',
                'content' => "\"El éxito es la suma de pequeños esfuerzos repetidos día tras día.\"\n\n\"No cuentes los días, haz que los días cuenten.\"\n\n\"La única forma de hacer un gran trabajo es amar lo que haces.\"",
                'category' => 'Inspiración',
                'color' => '#14B8A6',
                'is_pinned' => false,
            ],
            [
                'title' => 'Aprendizajes de programación',
                'content' => "💡 Siempre usar nombres descriptivos para variables\n💡 Comentar código complejo\n💡 Escribir tests para funciones críticas\n💡 Refactorizar regularmente\n💡 Mantener funciones pequeñas y enfocadas",
                'category' => 'Trabajo',
                'color' => '#3B82F6',
                'is_pinned' => false,
            ],
        ];

        foreach ($notes as $note) {
            Note::create($note);
        }
    }
}
