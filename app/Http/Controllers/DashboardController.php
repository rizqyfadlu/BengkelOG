<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Vehicle;
use App\Models\ServiceStandard;
use App\Models\VehicleReminder;
use App\Models\ServiceLog;
use App\Models\ExecutiveBroadcast;
use App\Models\FuelLog;
use App\Models\AuditLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {
    }
    private function getRealIp(Request $request): string
    {
        $candidates = [
            $request->header('x-vercel-forwarded-for'),
            $request->header('cf-connecting-ip'),
            $request->header('x-real-ip'),
            $request->header('x-forwarded-for'),
            $request->ip(),
        ];

        foreach ($candidates as $header) {
            if (!$header) continue;
            foreach (explode(',', $header) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return $request->ip() ?? '0.0.0.0';
    }

    private function buildFuelStats(?Vehicle $vehicle, float|int $monthlyFuelSpend): array
    {
        $stats = [
            'avgKmPerLiter' => null,
            'avgCostPerKm' => null,
            'monthlyFuelSpend' => $monthlyFuelSpend,
            'trend' => [
                'status' => 'insufficient',
                'delta' => null,
                'percentage' => null,
            ],
            'perLogMetrics' => [],
        ];

        if (!$vehicle || $vehicle->fuelLogs->isEmpty()) {
            return $stats;
        }

        $orderedLogs = $vehicle->fuelLogs->sortBy('odometer')->values();

        $totalDistance = 0;
        $efficiencyLiters = 0.0;
        $efficiencyCost = 0;
        $validRates = [];

        foreach ($orderedLogs as $idx => $log) {
            $kmPerLiter = null;
            $costPerKm = null;

            if ($idx > 0) {
                $prevLog = $orderedLogs[$idx - 1];
                $distance = $log->odometer - $prevLog->odometer;

                if ($distance > 0 && (float) $log->liters > 0) {
                    $kmPerLiter = round($distance / (float) $log->liters, 2);
                    $costPerKm = round($log->total_price / $distance);

                    $totalDistance += $distance;
                    $efficiencyLiters += (float) $log->liters;
                    $efficiencyCost += (int) $log->total_price;
                    $validRates[] = $kmPerLiter;
                }
            }

            $stats['perLogMetrics'][$log->id] = [
                'km_per_liter' => $kmPerLiter,
                'cost_per_km' => $costPerKm,
            ];
        }

        if ($totalDistance > 0 && $efficiencyLiters > 0) {
            $stats['avgKmPerLiter'] = round($totalDistance / $efficiencyLiters, 1);
            $stats['avgCostPerKm'] = round($efficiencyCost / $totalDistance);
        }

        // Hitung tren efisiensi (membandingkan pengisian terbaru vs pengisian sebelumnya, butuh minimal 3 log)
        if (count($validRates) >= 2) {
            $latestRate = $validRates[count($validRates) - 1];
            $prevRate   = $validRates[count($validRates) - 2];

            if ($prevRate > 0) {
                $delta = round($latestRate - $prevRate, 2);
                $pct   = round(($delta / $prevRate) * 100, 1);

                $status = 'stabil';
                if ($pct >= 3.0) {
                    $status = 'irit';
                } elseif ($pct <= -3.0) {
                    $status = 'boros';
                }

                $stats['trend'] = [
                    'status' => $status,
                    'delta' => $delta,
                    'percentage' => $pct,
                ];
            }
        }

        return $stats;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $vehicles = $user->vehicles()->with(['reminders.standard', 'serviceLogs', 'fuelLogs'])->get();
        $activeVehicle = $vehicles->firstWhere('id', $request->vehicle_id) ?? $vehicles->first();

        $monthlySpend = ServiceLog::whereIn('vehicle_id', $vehicles->pluck('id'))
            ->whereMonth('service_date', now()->month)
            ->whereYear('service_date', now()->year)
            ->sum('cost');

        $monthlyFuelSpend = FuelLog::whereIn('vehicle_id', $vehicles->pluck('id'))
            ->whereMonth('fill_date', now()->month)
            ->whereYear('fill_date', now()->year)
            ->sum('total_price');

        $fuelStats = $this->buildFuelStats($activeVehicle, $monthlyFuelSpend);
        $broadcast = ExecutiveBroadcast::where('is_active', true)->latest()->first();
        $overdueCount = $activeVehicle ? $activeVehicle->reminders->where('status', 'jatuh_tempo')->count() : 0;

        return view('dashboard.index', compact(
            'user', 'vehicles', 'activeVehicle', 'monthlySpend', 'monthlyFuelSpend', 'fuelStats', 'broadcast', 'overdueCount'
        ));
    }

    public function storeVehicle(Request $request)
    {
        $data = $request->validate([
            'vehicle_type' => 'required|in:motor,mobil',
            'brand_model' => 'required|string|max:100',
            'plate_number' => 'required|string|max:20',
            'year' => 'nullable|integer',
            'stnk_due_date' => 'nullable|date',
            'plate_due_date' => 'nullable|date',
            'current_odometer' => 'required|integer|min:0',
            'daily_km' => 'required|integer|min:1',
            'specs_note' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();
        $vehicle = $user->vehicles()->create($data);

        $standards = ServiceStandard::whereIn('vehicle_type', [$data['vehicle_type'], 'semua'])->get();
        foreach ($standards as $std) {
            VehicleReminder::create([
                'vehicle_id' => $vehicle->id,
                'service_standard_id' => $std->id,
                'last_service_km' => $data['current_odometer'],
                'last_service_date' => now(),
                'next_service_km' => $std->interval_km ? $data['current_odometer'] + $std->interval_km : null,
                'next_service_date' => $std->interval_months ? now()->addMonths($std->interval_months) : null,
                'status' => 'aman',
            ]);
        }

        $roleLabel = strtoupper($user->role);
        $jenisLabel = ucfirst($data['vehicle_type']);
        AuditLog::create([
            'user_id' => $user->id,
            'action' => "[{$roleLabel}] Menambahkan {$jenisLabel}: {$vehicle->brand_model} ({$vehicle->plate_number})",
            'target' => 'Garasi Pengguna',
            'ip_address' => $this->getRealIp($request),
        ]);

        return redirect()->route('dashboard', ['vehicle_id' => $vehicle->id])
            ->with('success', 'Kendaraan & masa berlaku STNK berhasil ditambahkan ke garasi!');
    }

    public function updateVehicle(Request $request, Vehicle $vehicle)
    {
        abort_if($vehicle->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'vehicle_type' => 'required|in:motor,mobil',
            'brand_model' => 'required|string|max:100',
            'plate_number' => 'required|string|max:20',
            'year' => 'nullable|integer',
            'stnk_due_date' => 'nullable|date',
            'plate_due_date' => 'nullable|date',
            'current_odometer' => 'required|integer|min:0',
            'daily_km' => 'required|integer|min:1',
            'specs_note' => 'nullable|string|max:255',
        ]);

        $vehicle->update($data);
        $this->recalculateReminders($vehicle, $data['current_odometer']);

        $user = auth()->user();
        $roleLabel = strtoupper($user->role);
        AuditLog::create([
            'user_id' => $user->id,
            'action' => "[{$roleLabel}] Mengubah data kendaraan: {$vehicle->brand_model} ({$vehicle->plate_number})",
            'target' => 'Garasi Pengguna',
            'ip_address' => $this->getRealIp($request),
        ]);

        return redirect()->route('dashboard', ['vehicle_id' => $vehicle->id])
            ->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroyVehicle(Request $request, Vehicle $vehicle)
    {
        abort_if($vehicle->user_id !== auth()->id(), 403);

        $user = auth()->user();
        $roleLabel = strtoupper($user->role);
        $label = "{$vehicle->brand_model} ({$vehicle->plate_number})";
        $vehicle->delete();

        AuditLog::create([
            'user_id' => $user->id,
            'action' => "[{$roleLabel}] Menghapus kendaraan: {$label}",
            'target' => 'Garasi Pengguna',
            'ip_address' => $this->getRealIp($request),
        ]);

        return redirect()->route('dashboard')
            ->with('success', "Kendaraan {$label} berhasil dihapus dari garasi.");
    }

    public function storeFuel(Request $request, Vehicle $vehicle)
    {
        abort_if($vehicle->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'fill_date' => 'required|date',
            'odometer' => 'required|integer|min:' . $vehicle->current_odometer,
            'liters' => 'required|numeric|min:0.1',
            'total_price' => 'required|integer|min:1000',
            'fuel_type' => 'required|string|max:50',
        ]);

        $vehicle->fuelLogs()->create($data);

        if ($data['odometer'] > $vehicle->current_odometer) {
            $vehicle->update(['current_odometer' => $data['odometer']]);
            $this->recalculateReminders($vehicle, $data['odometer']);
        }

        $hasOverdue = $vehicle->reminders()->where('status', 'jatuh_tempo')->exists();

        return back()
            ->with('success', 'Catatan pengisian BBM disimpan & konsumsi KM/L dihitung ulang!')
            ->with('oil_due_alert', $hasOverdue);
    }

    public function destroyFuel(FuelLog $fuelLog)
    {
        abort_if($fuelLog->vehicle->user_id !== auth()->id(), 403);
        $fuelLog->delete();

        return back()->with('success', 'Riwayat pengisian BBM berhasil dihapus.');
    }

    public function updateOdometer(Request $request, Vehicle $vehicle)
    {
        abort_if($vehicle->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'current_odometer' => 'required|integer|min:' . $vehicle->current_odometer,
        ]);

        $vehicle->update(['current_odometer' => $data['current_odometer']]);
        $this->recalculateReminders($vehicle, $data['current_odometer']);

        $hasOverdue = $vehicle->reminders()->where('status', 'jatuh_tempo')->exists();

        return back()
            ->with('success', 'Odometer diperbarui! Status komponen telah dihitung ulang.')
            ->with('oil_due_alert', $hasOverdue);
    }

    private function recalculateReminders(Vehicle $vehicle, int $currentOdometer): void
    {
        foreach ($vehicle->reminders as $reminder) {
            if ($reminder->next_service_km) {
                $remaining = $reminder->next_service_km - $currentOdometer;
                if ($remaining <= 0) {
                    $reminder->update(['status' => 'jatuh_tempo']);
                } elseif ($remaining <= 500) {
                    $reminder->update(['status' => 'segera']);
                } else {
                    $reminder->update(['status' => 'aman']);
                }
            }
        }
    }

    public function completeReminder(Request $request, VehicleReminder $reminder)
    {
        $vehicle = $reminder->vehicle;
        abort_if($vehicle->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'cost' => 'required|integer|min:0',
            'workshop_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:255',
        ]);

        ServiceLog::create([
            'vehicle_id' => $vehicle->id,
            'service_standard_id' => $reminder->service_standard_id,
            'service_title' => $reminder->standard->service_name_id,
            'service_date' => now(),
            'odometer_at_service' => $vehicle->current_odometer,
            'cost' => $data['cost'],
            'workshop_name' => $data['workshop_name'] ?? auth()->user()->favorite_workshop,
            'notes' => $data['notes'],
        ]);

        $std = $reminder->standard;
        $reminder->update([
            'last_service_km' => $vehicle->current_odometer,
            'last_service_date' => now(),
            'next_service_km' => $std->interval_km ? $vehicle->current_odometer + $std->interval_km : null,
            'next_service_date' => $std->interval_months ? now()->addMonths($std->interval_months) : null,
            'status' => 'aman',
        ]);

        return back()->with('success', 'Servis dicatat ke Buku Servis & pengingat di-reset!');
    }

    public function profile()
    {
        return view('dashboard.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $normalizedPhone = null;
        $normalizedWorkshopPhone = null;

        $data = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'phone' => [
                'nullable',
                'string',
                'max:25',
                function ($attribute, $value, $fail) use (&$normalizedPhone, $user) {
                    $check = AuthController::normalizeAndValidateIndoPhone($value);
                    if (!$check['valid']) {
                        return $fail($check['error']);
                    }
                    $normalizedPhone = $check['normalized'];
                    if ($normalizedPhone && User::where('phone', $normalizedPhone)->where('id', '!=', $user->id)->exists()) {
                        return $fail('Nomor HP / WhatsApp ini sudah digunakan akun lain.');
                    }
                },
            ],
            'favorite_workshop' => 'nullable|string|max:100',
            'workshop_phone' => [
                'nullable',
                'string',
                'max:25',
                function ($attribute, $value, $fail) use (&$normalizedWorkshopPhone) {
                    $check = AuthController::normalizeAndValidateIndoPhone($value);
                    if (!$check['valid']) {
                        return $fail('Nomor WA Bengkel tidak valid. Periksa kembali nomor yang dimasukkan.');
                    }
                    $normalizedWorkshopPhone = $check['normalized'];
                },
            ],
        ]);

        $data['phone'] = $normalizedPhone;
        $data['workshop_phone'] = $normalizedWorkshopPhone;
        $data['vibration_enabled'] = $request->has('vibration_enabled');
        $user->update($data);

        return back()->with('success', 'Profil & pengaturan notifikasi disimpan.');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        $this->auditLogger->log(
            request: $request,
            action: "Mengubah kata sandi akun melalui Profil: {$user->name}",
            target: 'User #' . $user->id,
            auditableType: User::class,
            auditableId: $user->id,
            userId: $user->id,
        );

        return back()->with('success', 'Kata sandi akun berhasil diperbarui.');
    }

    public function printLogbook()
    {
        $vehicles = auth()->user()->vehicles()->with('serviceLogs')->get();
        return view('dashboard.print', compact('vehicles'));
    }
}