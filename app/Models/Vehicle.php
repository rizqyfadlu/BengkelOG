<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'user_id', 'vehicle_type', 'brand_model', 'plate_number',
        'year', 'stnk_due_date', 'plate_due_date', 'current_odometer', 'daily_km', 'specs_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reminders()
    {
        return $this->hasMany(VehicleReminder::class);
    }

    public function serviceLogs()
    {
        return $this->hasMany(ServiceLog::class);
    }

    public function fuelLogs()
    {
        return $this->hasMany(FuelLog::class);
    }

    public function getHealthScoreAttribute(): int
    {
        $total = $this->reminders->count();
        if ($total === 0) return 100;

        $overdue = $this->reminders->where('status', 'jatuh_tempo')->count();
        $warning = $this->reminders->where('status', 'segera')->count();

        $score = 100 - ($overdue * 15) - ($warning * 5);
        return max(0, min(100, $score));
    }

    // Hitung rata-rata konsumsi BBM (km/liter) dari 2 pengisian terakhir
    public function getAvgKmPerLiterAttribute(): ?float
    {
        $logs = $this->fuelLogs()->orderByDesc('odometer')->take(2)->get();
        if ($logs->count() < 2) return null;

        $distance = $logs[0]->odometer - $logs[1]->odometer;
        if ($distance <= 0 || $logs[0]->liters <= 0) return null;

        return round($distance / $logs[0]->liters, 1);
    }
}