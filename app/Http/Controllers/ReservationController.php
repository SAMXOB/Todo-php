<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    public function index(): View
    {
        $reservations = Reservation::upcoming()->get();
        $allReservations = Reservation::latest('reservation_date')->latest('reservation_time')->get();

        $services = [
            'Corte de Cabello',
            'Manicure',
            'Pedicure',
            'Masaje Relajante',
            'Tratamiento Facial',
            'Depilación',
            'Tinte de Cabello',
            'Consulta Médica',
            'Consulta Dental',
            'Asesoría Legal',
        ];

        $availableSlots = $this->getAvailableSlots();

        return view('reservations.index', compact('reservations', 'allReservations', 'services', 'availableSlots'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:500',
        ]);

        $existingReservation = Reservation::where('reservation_date', $validated['reservation_date'])
            ->where('reservation_time', $validated['reservation_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existingReservation) {
            return redirect()->route('reservations.index')
                ->with('error', 'Este horario ya está reservado. Por favor selecciona otro.');
        }

        Reservation::create($validated);

        return redirect()->route('reservations.index')
            ->with('success', 'Reserva creada exitosamente. Estado: Pendiente de confirmación.');
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update($validated);

        $statusMessages = [
            'confirmed' => 'Reserva confirmada exitosamente.',
            'cancelled' => 'Reserva cancelada.',
            'pending' => 'Reserva marcada como pendiente.',
        ];

        return redirect()->route('reservations.index')
            ->with('success', $statusMessages[$validated['status']]);
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Reserva eliminada exitosamente.');
    }

    /**
     * Get available time slots
     */
    private function getAvailableSlots(): array
    {
        $slots = [
            '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
            '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
            '15:00', '15:30', '16:00', '16:30', '17:00', '17:30',
            '18:00', '18:30', '19:00', '19:30', '20:00'
        ];

        return $slots;
    }
}
