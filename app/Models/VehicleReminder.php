<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleReminder extends Model
{
    protected $fillable = [
        'vehicle_id', 'service_standard_id', 'last_service_km',
        'last_service_date', 'next_service_km', 'next_service_date', 'status',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function standard()
    {
        return $this->belongsTo(ServiceStandard::class, 'service_standard_id');
    }
}