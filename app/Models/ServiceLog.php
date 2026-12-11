<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceLog extends Model
{
    protected $fillable = [
        'vehicle_id', 'service_standard_id', 'service_title',
        'service_date', 'odometer_at_service', 'cost', 'workshop_name', 'notes',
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