<?php

namespace App\Services;

use App\Models\User;

class PasswordResetTokenService
{
    public const TTL_MINUTES = 30;

    /**
     * Build the expiration Unix timestamp 30 minutes from now.
     */
    public function generateExpiresTimestamp(): int
    {
        return now()->addMinutes(self::TTL_MINUTES)->timestamp;
    }

    /**
     * Generate a one-time HMAC-SHA256 reset token bound to email, expiration timestamp, and current password hash.
     */
    public function generate(User $user, int $expires): string
    {
        $payload = strtolower(trim($user->email)) . '|' . $expires . '|' . $user->password;

        return hash_hmac('sha256', $payload, (string) config('app.key'));
    }

    /**
     * Verify that the expiration timestamp is valid and has not passed yet.
     */
    public function isValidExpiration(mixed $expires): bool
    {
        if (!is_numeric($expires)) {
            return false;
        }

        $expiresString = (string) $expires;
        if (!ctype_digit($expiresString) || (string) (int) $expiresString !== $expiresString) {
            return false;
        }

        return now()->timestamp <= (int) $expiresString;
    }

    /**
     * Verify expiration and HMAC reset token against the user's current password hash using constant-time comparison.
     */
    public function verify(?User $user, string $token, mixed $expires, ?string $email = null): bool
    {
        if (!$user || $token === '' || !$this->isValidExpiration($expires)) {
            return false;
        }

        if ($email !== null && strtolower(trim($email)) !== strtolower(trim($user->email))) {
            return false;
        }

        return hash_equals($this->generate($user, (int) $expires), $token);
    }

    /**
     * Find a user by normalized email and verify expiration plus the given reset token.
     */
    public function verifyByEmail(string $email, string $token, mixed $expires): bool
    {
        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail === '' || $token === '' || !$this->isValidExpiration($expires)) {
            return false;
        }

        $user = User::where('email', $normalizedEmail)->first();

        return $this->verify($user, $token, $expires, $normalizedEmail);
    }
}
