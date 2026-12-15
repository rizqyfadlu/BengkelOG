<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Owner\UpdateAdminPinRequest;
use App\Http\Requests\Owner\UpdateUserNameRequest;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleReminder;
use App\Models\ServiceLog;
use App\Models\FuelLog;
use App\Models\AuditLog;
use App\Models\ExecutiveBroadcast;
use App\Services\AuditLogger;

class OwnerController extends Controller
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

    private function isPinAuthorized(): bool
    {
        $unlockedAt = session('owner_pin_unlocked_at');
        if (!$unlockedAt) {
            return false;
        }
        // Kedaluwarsa otomatis setelah 3 menit (180 detik)
        if ((now()->timestamp - (int) $unlockedAt) > 180) {
            session()->forget(['owner_pin_unlocked_at', 'owner_pin_once']);
            return false;
        }
        return true;
    }

    public function index()
    {
        $user = auth()->user();
        abort_unless($user->role === 'owner', 403);

        // Wajib baru saja melewati gerbang PIN (sekali buka). Jika di-reload, otomatis terkunci lagi!
        if (!session()->pull('owner_pin_once') || !$this->isPinAuthorized()) {
            session()->forget(['owner_pin_unlocked_at', 'owner_pin_once']);
            return view('owner.index', ['pinLocked' => true]);
        }

        $totalUsers = User::count();
        $motorCount = Vehicle::where('vehicle_type', 'motor')->count();
        $mobilCount = Vehicle::where('vehicle_type', 'mobil')->count();
        $avgSpend = ServiceLog::avg('cost') ?? 0;

        $totalReminders = VehicleReminder::count();
        $overdueReminders = VehicleReminder::where('status', 'jatuh_tempo')->count();
        $fleetHealth = $totalReminders > 0
            ? round((($totalReminders - $overdueReminders) / $totalReminders) * 100)
            : 100;

        $totalServiceRevenue = ServiceLog::sum('cost');
        $totalFuelLiters = FuelLog::sum('liters');
        $totalFuelSpend = FuelLog::sum('total_price');

        $topWorkshops = ServiceLog::whereNotNull('workshop_name')
            ->where('workshop_name', '!=', '')
            ->select('workshop_name', DB::raw('COUNT(*) as visits'), DB::raw('SUM(cost) as total_cost'))
            ->groupBy('workshop_name')
            ->orderByDesc('visits')
            ->take(5)
            ->get();

        $users = User::withCount('vehicles')
            ->orderByRaw("CASE WHEN role='owner' THEN 1 WHEN role='admin' THEN 2 ELSE 3 END")
            ->get();

        $usersById = $users->keyBy('id');

        $this->authorize('viewAny', AuditLog::class);

        $allVehicles = Vehicle::with('user')->latest()->get();
        $auditLogs = AuditLog::with('user')->latest()->take(25)->get()->map(function (AuditLog $log) use ($usersById) {
            $log->anomalies = $this->auditLogger->detectAnomalies($log);

            // Siapkan data detail user target untuk pop-up ketika nama di Aktivitas dipencet
            $targetUserId = null;
            if ($log->auditable_type === User::class && $log->auditable_id) {
                $targetUserId = (int) $log->auditable_id;
            } elseif ($log->target && preg_match('/^User #(\d+)/', $log->target, $m)) {
                $targetUserId = (int) $m[1];
            }

            $targetUser = $targetUserId ? $usersById->get($targetUserId) : null;
            if ($targetUser) {
                $log->short_target = "User #{$targetUser->id}";
                $log->target_user_detail = [
                    'id' => $targetUser->id,
                    'name' => $targetUser->name,
                    'email' => $targetUser->email,
                    'phone' => $targetUser->phone ?: '-',
                    'role' => strtoupper($targetUser->role),
                    'vehicles_count' => $targetUser->vehicles_count ?? 0,
                    'joined_at' => $targetUser->created_at ? $targetUser->created_at->format('d M Y H:i') : '-',
                    'exists' => true,
                ];
            } elseif ($targetUserId) {
                $oldName = is_array($log->old_values) ? ($log->old_values['name'] ?? null) : null;
                $oldEmail = is_array($log->old_values) ? ($log->old_values['email'] ?? null) : null;
                $log->short_target = "User #{$targetUserId}";
                $log->target_user_detail = [
                    'id' => $targetUserId,
                    'name' => $oldName ?? "User #{$targetUserId}",
                    'email' => $oldEmail ?? 'Akun sudah dihapus permanen',
                    'phone' => '-',
                    'role' => 'TERHAPUS',
                    'vehicles_count' => 0,
                    'joined_at' => '-',
                    'exists' => false,
                ];
            } else {
                $log->short_target = $log->target;
                $log->target_user_detail = null;
            }

            return $log;
        });
        $activeBroadcast = ExecutiveBroadcast::where('is_active', true)->latest()->first();

        return view('owner.index', [
            'pinLocked' => false,
            'totalUsers' => $totalUsers,
            'motorCount' => $motorCount,
            'mobilCount' => $mobilCount,
            'avgSpend' => $avgSpend,
            'fleetHealth' => $fleetHealth,
            'totalServiceRevenue' => $totalServiceRevenue,
            'totalFuelLiters' => $totalFuelLiters,
            'totalFuelSpend' => $totalFuelSpend,
            'topWorkshops' => $topWorkshops,
            'users' => $users,
            'allVehicles' => $allVehicles,
            'auditLogs' => $auditLogs,
            'activeBroadcast' => $activeBroadcast,
        ]);
    }

    public function verifyPin(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->role === 'owner', 403);

        $request->validate(['pin' => 'required|string']);

        $defaultPin = config('bengkel.default_owner_pin', '1144');
        $isValid = !empty($user->owner_pin)
            ? (Hash::check($request->pin, $user->owner_pin) || $request->pin === $user->owner_pin)
            : ($request->pin === $defaultPin);

        if (!$isValid) {
            return back()->withErrors(['pin' => 'PIN Keamanan Owner salah! Akses ditolak.']);
        }

        session([
            'owner_pin_unlocked_at' => now()->timestamp,
            'owner_pin_once' => true,
        ]);

        $this->auditLogger->log(
            request: $request,
            action: 'Membuka Gerbang PIN Ruang Owner / CEO',
            target: 'Owner Panel',
            userId: $user->id,
        );

        return redirect()->route('owner.index')->with('success', 'PIN terverifikasi. Selamat datang di Ruang Owner!');
    }

    public function lockPin()
    {
        abort_unless(auth()->user()->role === 'owner', 403);
        session()->forget(['owner_pin_unlocked_at', 'owner_pin_once']);
        return redirect()->route('owner.index')->with('success', 'Ruang Owner berhasil dikunci ulang.');
    }

    public function updatePin(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->role === 'owner' && $this->isPinAuthorized(), 403);

        $data = $request->validate([
            'new_pin' => 'required|digits_between:4,6|confirmed',
        ]);

        $user->update(['owner_pin' => Hash::make($data['new_pin'])]);
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: 'Memperbarui PIN Keamanan Owner',
            target: 'User #' . $user->id,
            auditableType: User::class,
            auditableId: $user->id,
            userId: $user->id,
        );

        return redirect()->route('owner.index')->with('success', 'PIN Keamanan Owner berhasil diperbarui!');
    }

    public function sendBroadcast(Request $request)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);

        $data = $request->validate([
            'title' => 'required|string|max:120',
            'message' => 'required|string|max:500',
        ]);

        ExecutiveBroadcast::where('is_active', true)->update(['is_active' => false]);

        ExecutiveBroadcast::create([
            'created_by' => auth()->id(),
            'title' => $data['title'],
            'message' => $data['message'],
            'is_active' => true,
        ]);

        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: 'Mengirim Executive Broadcast Getar: ' . $data['title'],
            target: 'Seluruh Pengguna',
            auditableType: ExecutiveBroadcast::class,
            newValues: ['title' => $data['title'], 'message' => $data['message']],
        );

        return redirect()->route('owner.index')->with('success', 'Executive Broadcast aktif & dikirim ke dashboard semua pengguna!');
    }

    public function stopBroadcast(Request $request)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);

        ExecutiveBroadcast::where('is_active', true)->update(['is_active' => false]);
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: 'Menonaktifkan Executive Broadcast aktif',
            target: 'Seluruh Pengguna',
            auditableType: ExecutiveBroadcast::class,
        );

        return redirect()->route('owner.index')->with('success', 'Executive Broadcast berhasil dihentikan.');
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);
        abort_if($user->id === auth()->id() || $user->role === 'owner', 403);

        $data = $request->validate(['role' => 'required|in:user,admin']);
        $oldRole = $user->role;
        $user->update(['role' => $data['role']]);
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: "Mengubah role {$user->name} menjadi " . strtoupper($data['role']),
            target: 'User #' . $user->id,
            auditableType: User::class,
            auditableId: $user->id,
            oldValues: ['name' => $user->name, 'email' => $user->email, 'role' => $oldRole],
            newValues: ['name' => $user->name, 'email' => $user->email, 'role' => $data['role']],
        );

        return redirect()->route('owner.index')->with('success', "Role {$user->name} berhasil diubah menjadi {$data['role']}.");
    }

    public function updateUserName(UpdateUserNameRequest $request, User $user)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);

        $data = $request->validated();
        $oldName = $user->name;
        $newName = trim($data['name']);

        $user->update(['name' => $newName]);
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: "Mengubah nama profil \"{$oldName}\" menjadi \"{$newName}\"",
            target: 'User #' . $user->id,
            auditableType: User::class,
            auditableId: $user->id,
            oldValues: ['name' => $oldName, 'email' => $user->email],
            newValues: ['name' => $newName, 'email' => $user->email],
        );

        return redirect()->route('owner.index')->with('success', "Nama profil berhasil diubah menjadi {$newName}.");
    }

    public function updateAdminPin(UpdateAdminPinRequest $request, User $user)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);
        abort_unless($user->role === 'admin', 403);

        $data = $request->validated();
        $user->update(['admin_pin' => Hash::make($data['admin_pin'])]);
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: "Mengubah PIN Admin untuk {$user->name}",
            target: 'User #' . $user->id,
            auditableType: User::class,
            auditableId: $user->id,
        );

        return redirect()->route('owner.index')->with('success', "PIN Admin untuk {$user->name} berhasil diperbarui.");
    }

    public function destroyUser(Request $request, User $user)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);
        abort_if($user->id === auth()->id() || $user->role === 'owner', 403);

        $name = $user->name;
        $userId = $user->id;
        $oldValues = $user->only(['id', 'name', 'email', 'role']);
        $user->delete();
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: "Menghapus akun pengguna: {$name}",
            target: 'User #' . $userId,
            auditableType: User::class,
            auditableId: $userId,
            oldValues: $oldValues,
            newValues: null,
        );

        return redirect()->route('owner.index')->with('success', "Akun {$name} berhasil dihapus permanen.");
    }

    public function destroyVehicle(Request $request, Vehicle $vehicle)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);

        $ownerName = $vehicle->user->name ?? 'User';
        $label = "{$vehicle->brand_model} ({$vehicle->plate_number})";
        $vehicleId = $vehicle->id;
        $oldValues = $vehicle->only(['id', 'vehicle_type', 'brand_model', 'plate_number', 'current_odometer']);
        $vehicle->delete();
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        $this->auditLogger->log(
            request: $request,
            action: "Menghapus kendaraan {$label} milik {$ownerName}",
            target: 'Manajemen Armada',
            auditableType: Vehicle::class,
            auditableId: $vehicleId,
            oldValues: $oldValues,
            newValues: null,
        );

        return redirect()->route('owner.index')->with('success', "Kendaraan {$label} milik {$ownerName} berhasil dihapus.");
    }

    public function bulkDestroyAuditLogs(Request $request)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);

        $data = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:audit_logs,id',
        ]);

        $deletedCount = AuditLog::whereIn('id', $data['ids'])->delete();
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        return redirect()->route('owner.index')->with('success', "{$deletedCount} catatan audit log terpilih berhasil dihapus.");
    }

    public function destroyAuditLog(AuditLog $auditLog)
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);
        $auditLog->delete();
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        return redirect()->route('owner.index')->with('success', '1 catatan audit log berhasil dihapus.');
    }

    public function clearAuditLogs()
    {
        abort_unless(auth()->user()->role === 'owner' && $this->isPinAuthorized(), 403);
        AuditLog::truncate();
        session(['owner_pin_once' => true, 'owner_pin_unlocked_at' => now()->timestamp]);

        return redirect()->route('owner.index')->with('success', 'Seluruh catatan audit log berhasil dibersihkan.');
    }
}