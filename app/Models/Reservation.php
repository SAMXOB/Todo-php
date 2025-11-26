<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name',
        'reservation_date',
        'reservation_time',
        'customer_name',
        'customer_email',
        'customer_phone',
        'notes',
        'status',
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function getFullDateTimeAttribute()
    {
        return $this->reservation_date->format('d/m/Y') . ' ' . substr($this->reservation_time, 0, 5);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('reservation_date', '>=', now()->toDateString())
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->orderBy('reservation_date')
                    ->orderBy('reservation_time');
    }
}
