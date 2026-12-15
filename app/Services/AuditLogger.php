<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogger
{
    public const HIGH_AMOUNT_THRESHOLD = 1000000;

    private const SENSITIVE_KEYS = [
        'password',
        'remember_token',
        'owner_pin',
        'admin_pin',
        'api_key',
        'token',
        'secret',
    ];

    private const NOMINAL_KEYS = [
        'cost',
        'total_price',
        'amount',
        'nominal',
        'price',
    ];

    /**
     * Record an append-only audit log entry with sanitized old/new payloads.
     */
    public function log(
        Request $request,
        string $action,
        ?string $target = null,
        ?string $auditableType = null,
        ?int $auditableId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'target' => $target,
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId,
            'old_values' => $this->sanitizePayload($oldValues),
            'new_values' => $this->sanitizePayload($newValues),
            'ip_address' => $this->resolveRealIp($request),
            'user_agent' => $request->userAgent(),
        ]);
    }

    /**
     * Detect sensitive or anomalous activities for visual badges in the Owner Audit Log.
     *
     * @return array<int, array{type: string, label: string, severity: string}>
     */
    public function detectAnomalies(AuditLog $log): array
    {
        $anomalies = [];
        $actionLower = strtolower($log->action ?? '');
        $old = is_array($log->old_values) ? $log->old_values : [];
        $new = is_array($log->new_values) ? $log->new_values : [];

        // 1. Data deletion
        if (str_contains($actionLower, 'hapus') || str_contains($actionLower, 'deleted') || (!empty($old) && empty($new))) {
            $anomalies[] = [
                'type' => 'deletion',
                'label' => 'Hapus Data',
                'severity' => 'high',
            ];
        }

        // 2. User role change
        $roleChanged = (array_key_exists('role', $old) || array_key_exists('role', $new))
            && (($old['role'] ?? null) !== ($new['role'] ?? null));
        if ($roleChanged || str_contains($actionLower, 'role')) {
            $anomalies[] = [
                'type' => 'role_change',
                'label' => 'Perubahan Role',
                'severity' => 'high',
            ];
        }

        // 3. High nominal value change
        if ($this->hasHighNominal($old) || $this->hasHighNominal($new)) {
            $anomalies[] = [
                'type' => 'high_nominal',
                'label' => 'Nominal Tinggi',
                'severity' => 'medium',
            ];
        }

        return $anomalies;
    }

    private function sanitizePayload(?array $payload): ?array
    {
        if ($payload === null) {
            return null;
        }

        $filtered = [];
        foreach ($payload as $key => $value) {
            if (in_array(strtolower((string) $key), self::SENSITIVE_KEYS, true)) {
                continue;
            }
            $filtered[$key] = $value;
        }

        return $filtered;
    }

    private function hasHighNominal(array $payload): bool
    {
        foreach (self::NOMINAL_KEYS as $key) {
            if (isset($payload[$key]) && is_numeric($payload[$key]) && (float) $payload[$key] >= self::HIGH_AMOUNT_THRESHOLD) {
                return true;
            }
        }

        return false;
    }

    private function resolveRealIp(Request $request): string
    {
        $candidates = [
            $request->header('x-vercel-forwarded-for'),
            $request->header('cf-connecting-ip'),
            $request->header('x-real-ip'),
            $request->header('x-forwarded-for'),
            $request->ip(),
        ];

        foreach ($candidates as $header) {
            if (!$header) {
                continue;
            }
            foreach (explode(',', $header) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return $request->ip() ?? '0.0.0.0';
    }
}
