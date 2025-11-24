<?php

class Booking
{
    private $dataFile;
    private $bookings;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../../data/bookings.json';
        if (!file_exists($this->dataFile)) {
            if (!is_dir(__DIR__ . '/../../data')) {
                mkdir(__DIR__ . '/../../data', 0777, true);
            }
            file_put_contents($this->dataFile, json_encode([]));
        }
        $this->bookings = json_decode(file_get_contents($this->dataFile), true);
    }

    private function save()
    {
        file_put_contents($this->dataFile, json_encode($this->bookings, JSON_PRETTY_PRINT));
    }

    public function getAll()
    {
        // Ordenar por fecha de la cita
        usort($this->bookings, function ($a, $b) {
            return strtotime($a['datetime']) - strtotime($b['datetime']);
        });
        return $this->bookings;
    }

    public function add($name, $email, $service, $datetime)
    {
        $newBooking = [
            'id' => uniqid(),
            'name' => $name,
            'email' => $email,
            'service' => $service,
            'datetime' => $datetime
        ];
        $this->bookings[] = $newBooking;
        $this->save();
    }

    public function delete($id)
    {
        $this->bookings = array_filter($this->bookings, function ($booking) use ($id) {
            return $booking['id'] !== $id;
        });
        $this->save();
    }

    /**
     * Devuelve los horarios disponibles para una fecha dada.
     * Simula un horario de 9:00 a 17:00 con citas de 1 hora.
     */
    public function getAvailableSlots($date)
    {
        $allSlots = [
            '09:00', '10:00', '11:00', '12:00',
            '13:00', '14:00', '15:00', '16:00', '17:00'
        ];

        $bookedSlots = [];
        foreach ($this->bookings as $booking) {
            $bookingDate = date('Y-m-d', strtotime($booking['datetime']));
            if ($bookingDate === $date) {
                $bookedSlots[] = date('H:i', strtotime($booking['datetime']));
            }
        }

        // Si la fecha es hoy, filtrar los horarios que ya pasaron
        if ($date === date('Y-m-d')) {
            $currentTime = date('H:i');
            $allSlots = array_filter($allSlots, function($slot) use ($currentTime) {
                return $slot > $currentTime;
            });
        }

        return array_diff($allSlots, $bookedSlots);
    }
}