<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Reunión de Equipo',
                'description' => 'Reunión semanal para revisar el progreso del proyecto',
                'event_date' => Carbon::now()->addDays(2),
                'start_time' => '10:00:00',
                'end_time' => '11:30:00',
                'location' => 'Sala de Conferencias A',
                'color' => '#3B82F6',
                'category' => 'Trabajo',
                'reminder_minutes' => 30,
                'is_all_day' => false,
            ],
            [
                'title' => 'Cumpleaños de Ana',
                'description' => 'Celebración de cumpleaños',
                'event_date' => Carbon::now()->addDays(5),
                'start_time' => '00:00:00',
                'end_time' => null,
                'location' => null,
                'color' => '#EC4899',
                'category' => 'Personal',
                'reminder_minutes' => 1440,
                'is_all_day' => true,
            ],
            [
                'title' => 'Consulta Médica',
                'description' => 'Chequeo médico anual',
                'event_date' => Carbon::now()->addDays(7),
                'start_time' => '15:00:00',
                'end_time' => '16:00:00',
                'location' => 'Hospital Central',
                'color' => '#10B981',
                'category' => 'Salud',
                'reminder_minutes' => 60,
                'is_all_day' => false,
            ],
            [
                'title' => 'Presentación del Proyecto',
                'description' => 'Presentación final del proyecto Q4',
                'event_date' => Carbon::now()->addDays(10),
                'start_time' => '14:00:00',
                'end_time' => '16:00:00',
                'location' => 'Auditorio Principal',
                'color' => '#EF4444',
                'category' => 'Trabajo',
                'reminder_minutes' => 60,
                'is_all_day' => false,
            ],
            [
                'title' => 'Clase de Yoga',
                'description' => 'Clase semanal de yoga y meditación',
                'event_date' => Carbon::now()->addDays(3),
                'start_time' => '18:30:00',
                'end_time' => '19:30:00',
                'location' => 'Gimnasio Ciudad',
                'color' => '#14B8A6',
                'category' => 'Deporte',
                'reminder_minutes' => 30,
                'is_all_day' => false,
            ],
            [
                'title' => 'Cena con Clientes',
                'description' => 'Cena de negocios con clientes importantes',
                'event_date' => Carbon::now()->addDays(4),
                'start_time' => '20:00:00',
                'end_time' => '22:00:00',
                'location' => 'Restaurante La Pergola',
                'color' => '#F59E0B',
                'category' => 'Trabajo',
                'reminder_minutes' => 60,
                'is_all_day' => false,
            ],
            [
                'title' => 'Vacaciones',
                'description' => 'Viaje a la playa',
                'event_date' => Carbon::now()->addDays(15),
                'start_time' => '00:00:00',
                'end_time' => null,
                'location' => 'Cancún, México',
                'color' => '#8B5CF6',
                'category' => 'Personal',
                'reminder_minutes' => 1440,
                'is_all_day' => true,
            ],
            [
                'title' => 'Webinar de Desarrollo',
                'description' => 'Webinar sobre las últimas tendencias en desarrollo web',
                'event_date' => Carbon::now()->addDays(6),
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'location' => 'Online - Zoom',
                'color' => '#3B82F6',
                'category' => 'Educación',
                'reminder_minutes' => 15,
                'is_all_day' => false,
            ],
            [
                'title' => 'Aniversario',
                'description' => 'Aniversario de bodas',
                'event_date' => Carbon::now()->addDays(20),
                'start_time' => '00:00:00',
                'end_time' => null,
                'location' => null,
                'color' => '#EC4899',
                'category' => 'Personal',
                'reminder_minutes' => 1440,
                'is_all_day' => true,
            ],
            [
                'title' => 'Partido de Fútbol',
                'description' => 'Partido amistoso del equipo local',
                'event_date' => Carbon::now()->addDays(8),
                'start_time' => '17:00:00',
                'end_time' => '19:00:00',
                'location' => 'Estadio Municipal',
                'color' => '#10B981',
                'category' => 'Deporte',
                'reminder_minutes' => 60,
                'is_all_day' => false,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
