<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'color',
        'category',
        'reminder_minutes',
        'is_all_day',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_all_day' => 'boolean',
    ];

    public function getFormattedDateAttribute()
    {
        return $this->event_date->format('d/m/Y');
    }

    public function getFormattedTimeAttribute()
    {
        if ($this->is_all_day) {
            return 'Todo el día';
        }
        $start = substr($this->start_time, 0, 5);
        $end = $this->end_time ? ' - ' . substr($this->end_time, 0, 5) : '';
        return $start . $end;
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString())
                    ->orderBy('event_date')
                    ->orderBy('start_time');
    }

    public function scopeByMonth($query, $year, $month)
    {
        return $query->whereYear('event_date', $year)
                    ->whereMonth('event_date', $month);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function getIsUpcomingAttribute()
    {
        return $this->event_date >= now()->toDateString();
    }

    public function getReminderTextAttribute()
    {
        if (!$this->reminder_minutes) {
            return 'Sin recordatorio';
        }

        if ($this->reminder_minutes < 60) {
            return $this->reminder_minutes . ' minutos antes';
        }

        $hours = floor($this->reminder_minutes / 60);
        if ($hours < 24) {
            return $hours . ' hora(s) antes';
        }

        $days = floor($hours / 24);
        return $days . ' día(s) antes';
    }
}
