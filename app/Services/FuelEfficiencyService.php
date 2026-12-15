<?php

namespace App\Services;

use App\Models\Vehicle;
use Carbon\Carbon;

class FuelEfficiencyService
{
    /**
     * Calculate fuel efficiency (km/L), operational cost per km (Rp/km),
     * efficiency trend vs previous fill-up, and monthly fuel spend for a vehicle.
     */
    public function calculateForVehicle(?Vehicle $vehicle): array
    {
        if (!$vehicle) {
            return $this->emptyMetrics();
        }

        $logs = $vehicle->fuelLogs
            ->sortBy([
                ['odometer', 'asc'],
                ['fill_date', 'asc'],
                ['id', 'asc'],
            ])
            ->values();

        $perLogMetrics = [];
        $validIntervals = [];
        $totalDistance = 0;
        $totalIntervalLiters = 0.0;
        $totalIntervalCost = 0;

        foreach ($logs as $index => $log) {
            if ($index === 0) {
                $perLogMetrics[$log->id] = [
                    'distance' => null,
                    'km_per_liter' => null,
                    'cost_per_km' => null,
                ];
                continue;
            }

            $prev = $logs[$index - 1];
            $distance = (int) $log->odometer - (int) $prev->odometer;
            $liters = (float) $log->liters;
            $price = (int) $log->total_price;

            if ($distance > 0 && $liters > 0) {
                $kmPerLiter = round($distance / $liters, 1);
                $costPerKm = (int) round($price / $distance);

                $perLogMetrics[$log->id] = [
                    'distance' => $distance,
                    'km_per_liter' => $kmPerLiter,
                    'cost_per_km' => $costPerKm,
                ];

                $validIntervals[] = [
                    'km_per_liter' => $kmPerLiter,
                    'cost_per_km' => $costPerKm,
                ];

                $totalDistance += $distance;
                $totalIntervalLiters += $liters;
                $totalIntervalCost += $price;
            } else {
                $perLogMetrics[$log->id] = [
                    'distance' => $distance > 0 ? $distance : null,
                    'km_per_liter' => null,
                    'cost_per_km' => null,
                ];
            }
        }

        $avgKmPerLiter = ($totalDistance > 0 && $totalIntervalLiters > 0)
            ? round($totalDistance / $totalIntervalLiters, 1)
            : null;

        $avgCostPerKm = $totalDistance > 0
            ? (int) round($totalIntervalCost / $totalDistance)
            : null;

        $latestInterval = count($validIntervals) > 0 ? $validIntervals[count($validIntervals) - 1] : null;
        $previousInterval = count($validIntervals) > 1 ? $validIntervals[count($validIntervals) - 2] : null;

        $trend = $this->computeTrend($latestInterval, $previousInterval);

        $now = Carbon::now();
        $monthlyFuelSpend = (int) $logs->filter(function ($log) use ($now) {
            $date = Carbon::parse($log->fill_date);
            return $date->month === $now->month && $date->year === $now->year;
        })->sum('total_price');

        return [
            'avgKmPerLiter' => $avgKmPerLiter,
            'latestKmPerLiter' => $latestInterval['km_per_liter'] ?? null,
            'avgCostPerKm' => $avgCostPerKm,
            'latestCostPerKm' => $latestInterval['cost_per_km'] ?? null,
            'trend' => $trend,
            'monthlyFuelSpend' => $monthlyFuelSpend,
            'perLogMetrics' => $perLogMetrics,
        ];
    }

    private function computeTrend(?array $latest, ?array $previous): array
    {
        if (!$latest || !$previous || $previous['km_per_liter'] <= 0) {
            return [
                'status' => 'insufficient',
                'delta' => null,
                'percentage' => null,
            ];
        }

        $delta = round($latest['km_per_liter'] - $previous['km_per_liter'], 1);
        $percentage = round(($delta / $previous['km_per_liter']) * 100, 1);

        if (abs($percentage) < 2.0) {
            $status = 'stabil';
        } elseif ($delta > 0) {
            $status = 'irit';
        } else {
            $status = 'boros';
        }

        return [
            'status' => $status,
            'delta' => $delta,
            'percentage' => $percentage,
        ];
    }

    private function emptyMetrics(): array
    {
        return [
            'avgKmPerLiter' => null,
            'latestKmPerLiter' => null,
            'avgCostPerKm' => null,
            'latestCostPerKm' => null,
            'trend' => [
                'status' => 'insufficient',
                'delta' => null,
                'percentage' => null,
            ],
            'monthlyFuelSpend' => 0,
            'perLogMetrics' => [],
        ];
    }
}
