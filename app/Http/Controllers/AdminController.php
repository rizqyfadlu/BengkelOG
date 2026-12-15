<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleReminder;
use App\Models\ServiceStandard;
use App\Models\AuditLog;
use App\Services\AuditLogger;

class AdminController extends Controller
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

    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $stats = [
            'users' => User::count(),
            'vehicles' => Vehicle::count(),
            'overdue' => VehicleReminder::where('status', 'jatuh_tempo')->count(),
        ];

        $standards = ServiceStandard::orderBy('id')->get();
        $users = User::withCount('vehicles')->latest()->get();

        return view('admin.index', compact('stats', 'standards', 'users'));
    }

    public function storeStandard(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $data = $request->validate([
            'service_name_id' => 'required|string|max:100',
            'service_name_en' => 'required|string|max:100',
            'vehicle_type' => 'required|in:motor,mobil,semua',
            'interval_label_id' => 'required|string|max:100',
            'interval_label_en' => 'required|string|max:100',
            'interval_km' => 'nullable|integer',
            'interval_months' => 'nullable|integer',
            'notes_id' => 'nullable|string',
            'notes_en' => 'nullable|string',
        ]);

        $std = ServiceStandard::create($data);

        $this->auditLogger->log(
            request: $request,
            action: 'Menambahkan standar servis baru: ' . $std->service_name_id,
            target: 'Master Standar #' . $std->id,
            auditableType: ServiceStandard::class,
            auditableId: $std->id,
            oldValues: null,
            newValues: $std->only(['service_name_id', 'vehicle_type', 'interval_label_id', 'interval_km', 'interval_months']),
        );

        return back()->with('success', 'Standar perawatan baru berhasil ditambahkan.');
    }

    public function updateStandard(Request $request, ServiceStandard $standard)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $data = $request->validate([
            'service_name_id' => 'required|string|max:100',
            'interval_label_id' => 'required|string|max:100',
            'interval_km' => 'nullable|integer',
            'notes_id' => 'nullable|string',
        ]);

        $oldValues = $standard->only(['service_name_id', 'interval_label_id', 'interval_km', 'notes_id']);
        $standard->update($data);

        $this->auditLogger->log(
            request: $request,
            action: 'Mengubah interval standar: ' . $standard->service_name_id,
            target: 'Master Standar #' . $standard->id,
            auditableType: ServiceStandard::class,
            auditableId: $standard->id,
            oldValues: $oldValues,
            newValues: $standard->only(['service_name_id', 'interval_label_id', 'interval_km', 'notes_id']),
        );

        return back()->with('success', 'Standar perawatan diperbarui.');
    }

    public function destroyStandard(Request $request, ServiceStandard $standard)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $name = $standard->service_name_id;
        $standardId = $standard->id;
        $oldValues = $standard->only(['id', 'service_name_id', 'vehicle_type', 'interval_label_id', 'interval_km']);
        $standard->delete();

        $this->auditLogger->log(
            request: $request,
            action: 'Menghapus standar servis: ' . $name,
            target: 'Master Standar',
            auditableType: ServiceStandard::class,
            auditableId: $standardId,
            oldValues: $oldValues,
            newValues: null,
        );

        return back()->with('success', 'Standar perawatan dihapus.');
    }
}