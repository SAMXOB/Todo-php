<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            'Corte de Cabello',
            'Manicure',
            'Pedicure',
            'Masaje Relajante',
            'Tratamiento Facial',
            'Consulta Médica',
            'Consulta Dental',
        ];

        $customers = [
            ['name' => 'María González', 'email' => 'maria@ejemplo.com', 'phone' => '555-1234'],
            ['name' => 'Juan Pérez', 'email' => 'juan@ejemplo.com', 'phone' => '555-5678'],
            ['name' => 'Ana Martínez', 'email' => 'ana@ejemplo.com', 'phone' => '555-9012'],
            ['name' => 'Carlos Rodríguez', 'email' => 'carlos@ejemplo.com', 'phone' => '555-3456'],
            ['name' => 'Laura Sánchez', 'email' => 'laura@ejemplo.com', 'phone' => '555-7890'],
        ];

        $statuses = ['pending', 'confirmed', 'cancelled'];

        for ($i = 0; $i < 10; $i++) {
            $customer = $customers[array_rand($customers)];
            $date = Carbon::today()->addDays(rand(0, 14));
            $hour = rand(9, 19);
            $minute = rand(0, 1) * 30;
            $time = sprintf('%02d:%02d', $hour, $minute);

            Reservation::create([
                'service_name' => $services[array_rand($services)],
                'reservation_date' => $date,
                'reservation_time' => $time,
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'customer_phone' => $customer['phone'],
                'notes' => rand(0, 1) ? 'Reserva de ejemplo' : null,
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
