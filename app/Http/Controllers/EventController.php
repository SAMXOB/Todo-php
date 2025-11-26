<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::query();

        $currentMonth = $request->get('month', now()->format('Y-m'));
        list($year, $month) = explode('-', $currentMonth);

        $query->byMonth($year, $month);

        if ($request->has('category') && $request->category != '') {
            $query->byCategory($request->category);
        }

        $events = $query->orderBy('event_date')
                       ->orderBy('start_time')
                       ->get();

        $upcomingEvents = Event::upcoming()->limit(5)->get();

        $categories = Event::distinct()->pluck('category')->filter()->sort();

        $colors = [
            '#3B82F6' => 'Azul',
            '#10B981' => 'Verde',
            '#F59E0B' => 'Naranja',
            '#EF4444' => 'Rojo',
            '#8B5CF6' => 'Morado',
            '#EC4899' => 'Rosa',
            '#14B8A6' => 'Turquesa',
            '#F97316' => 'Naranja Oscuro',
        ];

        $calendarData = $this->generateCalendarData($year, $month, $events);

        return view('events.index', compact('events', 'upcomingEvents', 'categories', 'colors', 'calendarData', 'currentMonth'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:7',
            'category' => 'nullable|string|max:100',
            'reminder_minutes' => 'nullable|integer',
            'is_all_day' => 'nullable|boolean',
        ]);

        $validated['color'] = $validated['color'] ?? '#3B82F6';
        $validated['category'] = $validated['category'] ?? 'General';
        $validated['is_all_day'] = $request->has('is_all_day');

        $event = Event::create($validated);
        $monthParam = Carbon::parse($event->event_date)->format('Y-m');

        return redirect()->route('events.index', ['month' => $monthParam])
            ->with('success', 'Evento creado exitosamente.');
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'sometimes|required|date',
            'start_time' => 'sometimes|required',
            'end_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:7',
            'category' => 'nullable|string|max:100',
            'reminder_minutes' => 'nullable|integer',
            'is_all_day' => 'nullable|boolean',
        ]);

        $validated['is_all_day'] = $request->has('is_all_day');

        $event->update($validated);
        $monthParam = Carbon::parse($event->event_date)->format('Y-m');

        return redirect()->route('events.index', ['month' => $monthParam])
            ->with('success', 'Evento actualizado exitosamente.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Evento eliminado exitosamente.');
    }

    private function generateCalendarData($year, $month, $events)
    {
        $firstDay = Carbon::create($year, $month, 1);
        $lastDay = $firstDay->copy()->endOfMonth();

        $startDayOfWeek = $firstDay->dayOfWeek;

        $startDayOfWeek = ($startDayOfWeek == 0) ? 6 : $startDayOfWeek - 1;

        $daysInMonth = $lastDay->day;

        $weeks = [];
        $currentWeek = array_fill(0, 7, null);

        for ($i = 0; $i < $startDayOfWeek; $i++) {
            $currentWeek[$i] = ['day' => null, 'events' => []];
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($year, $month, $day);
            $dayOfWeek = $date->dayOfWeek;
            $dayOfWeek = ($dayOfWeek == 0) ? 6 : $dayOfWeek - 1;

            $dayEvents = $events->filter(function($event) use ($date) {
                return $event->event_date->isSameDay($date);
            });

            $currentWeek[$dayOfWeek] = [
                'day' => $day,
                'date' => $date->toDateString(),
                'events' => $dayEvents,
                'isToday' => $date->isToday(),
            ];

            if ($dayOfWeek == 6 || $day == $daysInMonth) {
                if ($day == $daysInMonth && $dayOfWeek < 6) {
                    for ($i = $dayOfWeek + 1; $i < 7; $i++) {
                        $currentWeek[$i] = ['day' => null, 'events' => []];
                    }
                }
                $weeks[] = $currentWeek;
                $currentWeek = array_fill(0, 7, null);
            }
        }

        return [
            'weeks' => $weeks,
            'monthName' => $firstDay->locale('es')->monthName,
            'year' => $year,
            'month' => $month,
            'prevMonth' => $firstDay->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $firstDay->copy()->addMonth()->format('Y-m'),
        ];
    }
}
