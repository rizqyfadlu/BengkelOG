<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceStandard extends Model
{
    protected $fillable = [
        'service_name_id', 'service_name_en', 'vehicle_type',
        'interval_label_id', 'interval_label_en', 'interval_km',
        'interval_months', 'notes_id', 'notes_en',
    ];

    public function reminders()
    {
        return $this->hasMany(VehicleReminder::class);
    }
}