<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleReminder;
use App\Models\ServiceLog;
use App\Models\AuditLog;
use App\Models\ExecutiveBroadcast;

class OwnerController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        $totalUsers = User::count();
        $motorCount = Vehicle::where('vehicle_type', 'motor')->count();
        $mobilCount = Vehicle::where('vehicle_type', 'mobil')->count();
        $avgSpend = ServiceLog::avg('cost') ?? 0;

        // Global Fleet Health Index
        $totalReminders = VehicleReminder::count();
        $overdueReminders = VehicleReminder::where('status', 'jatuh_tempo')->count();
        $fleetHealth = $totalReminders > 0
            ? round((($totalReminders - $overdueReminders) / $totalReminders) * 100)
            : 100;

        $users = User::orderByRaw("CASE WHEN role='owner' THEN 1 WHEN role='admin' THEN 2 ELSE 3 END")->get();
        $auditLogs = AuditLog::with('user')->latest()->take(15)->get();
        $activeBroadcast = ExecutiveBroadcast::where('is_active', true)->latest()->first();

        return view('owner.index', compact(
            'totalUsers', 'motorCount', 'mobilCount', 'avgSpend',
            'fleetHealth', 'users', 'auditLogs', 'activeBroadcast'
        ));
    }

    public function sendBroadcast(Request $request)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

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

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Mengirim Executive Broadcast Getar: ' . $data['title'],
            'target' => 'Seluruh Pengguna',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Executive Broadcast aktif & dikirim ke dashboard semua pengguna!');
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless(auth()->user()->role === 'owner', 403);
        abort_if($user->id === auth()->id(), 403);

        $data = $request->validate(['role' => 'required|in:user,admin']);
        $user->update(['role' => $data['role']]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => "Mengubah role {$user->name} menjadi " . strtoupper($data['role']),
            'target' => 'User #' . $user->id,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Role {$user->name} berhasil diubah menjadi {$data['role']}.");
    }
}