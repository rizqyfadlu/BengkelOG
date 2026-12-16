<?php

namespace App\Services;

use App\Models\User;

class PasswordResetTokenService
{
    /**
     * Generate a one-time HMAC-SHA256 reset token bound to the user's email and current password hash.
     */
    public function generate(User $user): string
    {
        $payload = strtolower(trim($user->email)) . '|' . $user->password;

        return hash_hmac('sha256', $payload, (string) config('app.key'));
    }

    /**
     * Verify a reset token against the user's current password hash using constant-time comparison.
     */
    public function verify(?User $user, string $token): bool
    {
        if (!$user || $token === '') {
            return false;
        }

        return hash_equals($this->generate($user), $token);
    }

    /**
     * Find a user by normalized email and verify the given reset token.
     */
    public function verifyByEmail(string $email, string $token): bool
    {
        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail === '' || $token === '') {
            return false;
        }

        $user = User::where('email', $normalizedEmail)->first();

        return $this->verify($user, $token);
    }
}
