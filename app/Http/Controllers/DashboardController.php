<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\ServiceStandard;
use App\Models\VehicleReminder;
use App\Models\ServiceLog;
use App\Models\ExecutiveBroadcast;
use App\Models\FuelLog;
use App\Models\AuditLog;
use App\Services\AuditLogger;
use App\Services\FuelEfficiencyService;

class DashboardController extends Controller
{
    public function __construct(
        private readonly FuelEfficiencyService $fuelEfficiencyService,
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

        $broadcast = ExecutiveBroadcast::where('is_active', true)->latest()->first();
        $overdueCount = $activeVehicle ? $activeVehicle->reminders->where('status', 'jatuh_tempo')->count() : 0;
        $fuelStats = $this->fuelEfficiencyService->calculateForVehicle($activeVehicle);

        return view('dashboard.index', compact(
            'user', 'vehicles', 'activeVehicle', 'monthlySpend', 'monthlyFuelSpend', 'broadcast', 'overdueCount', 'fuelStats'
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
        $this->auditLogger->log(
            request: $request,
            action: "[{$roleLabel}] Menambahkan {$jenisLabel}: {$vehicle->brand_model} ({$vehicle->plate_number})",
            target: 'Garasi Pengguna',
            auditableType: Vehicle::class,
            auditableId: $vehicle->id,
            oldValues: null,
            newValues: $vehicle->only(['vehicle_type', 'brand_model', 'plate_number', 'current_odometer']),
            userId: $user->id,
        );

        return redirect()->route('dashboard', ['vehicle_id' => $vehicle->id])
            ->with('success', 'Kendaraan & masa berlaku STNK berhasil ditambahkan ke garasi!');
    }

    public function storeFuel(Request $request, Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);

        $data = $request->validate([
            'fill_date' => 'required|date',
            'odometer' => 'required|integer|min:' . $vehicle->current_odometer,
            'liters' => 'required|numeric|min:0.1',
            'total_price' => 'required|integer|min:1000',
            'fuel_type' => 'required|string|max:50',
        ]);

        $fuelLog = $vehicle->fuelLogs()->create($data);

        $this->auditLogger->log(
            request: $request,
            action: "Mencatat pengisian BBM {$vehicle->brand_model} ({$fuelLog->fuel_type})",
            target: 'FuelLog #' . $fuelLog->id,
            auditableType: FuelLog::class,
            auditableId: $fuelLog->id,
            oldValues: null,
            newValues: $fuelLog->only(['fill_date', 'odometer', 'liters', 'total_price', 'fuel_type']),
        );

        if ($data['odometer'] > $vehicle->current_odometer) {
            $vehicle->update(['current_odometer' => $data['odometer']]);
            $this->recalculateReminders($vehicle, $data['odometer']);
        }

        $hasOverdue = $vehicle->reminders()->where('status', 'jatuh_tempo')->exists();

        return back()
            ->with('success', 'Catatan pengisian BBM disimpan & konsumsi KM/L dihitung ulang!')
            ->with('oil_due_alert', $hasOverdue);
    }

    public function destroyFuel(Request $request, FuelLog $fuelLog)
    {
        $this->authorize('update', $fuelLog->vehicle);

        $oldValues = $fuelLog->only(['id', 'vehicle_id', 'fill_date', 'odometer', 'liters', 'total_price', 'fuel_type']);
        $fuelId = $fuelLog->id;
        $fuelLog->delete();

        $this->auditLogger->log(
            request: $request,
            action: "Menghapus catatan pengisian BBM #{$fuelId}",
            target: 'FuelLog #' . $fuelId,
            auditableType: FuelLog::class,
            auditableId: $fuelId,
            oldValues: $oldValues,
            newValues: null,
        );

        return back()->with('success', 'Riwayat pengisian BBM berhasil dihapus.');
    }

    public function updateOdometer(Request $request, Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);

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
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'favorite_workshop' => 'nullable|string|max:100',
            'workshop_phone' => 'nullable|string|max:20',
        ]);

        $data['vibration_enabled'] = $request->has('vibration_enabled');
        $user->update($data);

        return back()->with('success', 'Profil & pengaturan notifikasi disimpan.');
    }

    public function printLogbook()
    {
        $vehicles = auth()->user()->vehicles()->with('serviceLogs')->get();
        return view('dashboard.print', compact('vehicles'));
    }
}