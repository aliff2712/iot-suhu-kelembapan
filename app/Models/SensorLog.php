<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    protected $fillable = [
        'suhu',
        'kelembaban',
        'lokasi',
        'alert_sent',
    ];

    protected $casts = [
        'suhu'        => 'float',
        'kelembaban'  => 'float',
        'alert_sent'  => 'boolean',
    ];

    // Scope untuk data hari ini
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Scope untuk data 1 jam terakhir
    public function scopeLastHour($query)
    {
        return $query->where('created_at', '>=', now()->subHour());
    }
}
