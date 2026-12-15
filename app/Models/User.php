<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'role', 'vibration_enabled',
        'favorite_workshop', 'workshop_phone', 'password', 'owner_pin', 'admin_pin',
    ];

    protected $hidden = ['remember_token', 'owner_pin', 'admin_pin'];

    public function isOwner(): bool
    {
        return $this->role === 'owner'
            || in_array(strtolower($this->email), array_map('strtolower', config('bengkel.owner_emails', [])));
    }

    public function isAdmin(): bool
    {
        return $this->isOwner()
            || $this->role === 'admin'
            || in_array(strtolower($this->email), array_map('strtolower', config('bengkel.admin_emails', [])));
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}