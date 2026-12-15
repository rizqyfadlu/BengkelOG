<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    /**
     * Only the owner role may view audit logs.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'owner';
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        return $user->role === 'owner';
    }
}
