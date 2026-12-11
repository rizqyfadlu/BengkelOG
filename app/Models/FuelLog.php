<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelLog extends Model
{
    protected $fillable = [
        'vehicle_id', 'fill_date', 'odometer', 'liters', 'total_price', 'fuel_type', 'is_full_tank',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}