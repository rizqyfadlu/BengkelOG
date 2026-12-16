<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ForgotPasswordTokenRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\PasswordResetTokenService;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly PasswordResetTokenService $passwordResetTokenService,
    ) {
    }

    public static function canonicalizeEmail(string $email): string
    {
        $clean = strtolower(trim($email));
        $parts = explode('@', $clean);
        if (count($parts) !== 2) {
            return $clean;
        }

        [$local, $domain] = $parts;
        if (in_array($domain, ['gmail.com', 'googlemail.com'], true)) {
            $local = explode('+', $local)[0];
            $local = str_replace('.', '', $local);
        }

        return $local . '@' . $domain;
    }

    public static function isEmailAlreadyRegistered(string $email): bool
    {
        $clean = strtolower(trim($email));
        if (User::whereRaw('LOWER(email) = ?', [$clean])->exists()) {
            return true;
        }

        $parts = explode('@', $clean);
        if (count($parts) === 2 && in_array($parts[1], ['gmail.com', 'googlemail.com'], true)) {
            $canonicalTarget = self::canonicalizeEmail($clean);
            $existingGmails = User::where('email', 'like', '%@gmail.com')
                ->orWhere('email', 'like', '%@googlemail.com')
                ->pluck('email');

            foreach ($existingGmails as $existingEmail) {
                if (self::canonicalizeEmail((string) $existingEmail) === $canonicalTarget) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function normalizeAndValidateIndoPhone(?string $rawPhone): array
    {
        $genericError = 'Nomor HP / WhatsApp tidak valid atau tidak aktif. Periksa kembali nomor Anda.';

        if ($rawPhone === null || trim($rawPhone) === '') {
            return ['valid' => true, 'normalized' => null, 'error' => null];
        }

        // Bersihkan karakter non-digit dan normalisasi ke 628...
        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (str_starts_with($digits, '08')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        // Wajib prefix operator Indonesia resmi & panjang standar 11–13 digit lokal (total 12–14 digit dengan 62)
        if (!preg_match('/^628(1[1-9]|2[1-3]|3[1-8]|5[1-9]|7[7-8]|8[1-9]|9[5-9])\d{7,9}$/', $digits)) {
            return ['valid' => false, 'normalized' => null, 'error' => $genericError];
        }

        $subscriber = substr($digits, 2); // 8xxxxxxxxxx

        // Tolak digit kembar / berulang tidak wajar
        if (preg_match('/^(\d)\1+$/', $subscriber) || preg_match('/(\d)\1{4,}/', $subscriber)) {
            return ['valid' => false, 'normalized' => null, 'error' => $genericError];
        }

        // Tolak deret angka berurutan naik/turun
        $ascending  = '01234567890123456789';
        $descending = '98765432109876543210';
        for ($i = 0; $i <= strlen($subscriber) - 5; $i++) {
            $chunk = substr($subscriber, $i, 5);
            if (str_contains($ascending, $chunk) || str_contains($descending, $chunk)) {
                return ['valid' => false, 'normalized' => null, 'error' => $genericError];
            }
        }

        // Tolak pola berulang seperti 8121212121
        if (preg_match('/^8(\d{2})\1{2,}/', $subscriber)) {
            return ['valid' => false, 'normalized' => null, 'error' => $genericError];
        }

        return [
            'valid' => true,
            'normalized' => $digits,
            'error' => null,
        ];
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = Str::transliterate(
            Str::lower(trim((string) $credentials['email'])) . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $mins = intdiv($seconds, 60);
            $secs = $seconds % 60;
            $waitText = $mins > 0
                ? ($secs > 0 ? "{$mins} menit {$secs} detik" : "{$mins} menit")
                : "{$secs} detik";

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan masuk yang gagal. Silakan tunggu {$waitText} lagi atau gunakan menu Lupa Kata Sandi.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        RateLimiter::hit($throttleKey, 180); // Kunci 3 menit jika mencapai 5x gagal
        $remaining = RateLimiter::retriesLeft($throttleKey, 5);

        $errorMessage = $remaining > 0 && $remaining <= 2
            ? "Email atau kata sandi salah. Sisa {$remaining} percobaan lagi sebelum dikunci sementara selama 3 menit."
            : ($remaining === 0
                ? 'Terlalu banyak percobaan masuk yang gagal. Silakan tunggu 3 menit lagi atau gunakan menu Lupa Kata Sandi.'
                : 'Email atau kata sandi salah.');

        return back()->withErrors([
            'email' => $errorMessage,
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function checkRegisterAvailability(Request $request): JsonResponse
    {
        $normalizedPhone = null;

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'email:rfc',
                'max:60',
                function ($attribute, $value, $fail) {
                    $parts = explode('@', strtolower(trim((string) $value)));
                    if (count($parts) !== 2) {
                        return $fail('Alamat email tidak valid.');
                    }
                    [$local, $domain] = $parts;

                    if (strlen($local) < 4 || strlen($local) > 30) {
                        return $fail('Alamat email tidak valid.');
                    }

                    $allowedDomains = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com', 'live.com'];
                    $isOfficialTld = preg_match('/\.(ac\.id|sch\.id|go\.id|or\.id|co\.id)$/', $domain);
                    if (!in_array($domain, $allowedDomains, true) && !$isOfficialTld) {
                        return $fail('Gunakan penyedia email pribadi atau institusi yang resmi.');
                    }

                    $lettersOnly = preg_replace('/[^a-z]/', '', $local);
                    if (strlen($lettersOnly) < 3 || preg_match('/(.)\1{3,}/', $local) || preg_match('/(asdf|qwer|zxcv|hjkl|yuio|123456|abcdef|testing|spam|fake|dummy|asal)/i', $local) || preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/i', $lettersOnly)) {
                        return $fail('Alamat email tidak valid atau tidak dapat digunakan.');
                    }

                    if (self::isEmailAlreadyRegistered((string) $value)) {
                        return $fail('Email ini sudah terdaftar. Silakan masuk atau gunakan menu Lupa Kata Sandi.');
                    }
                },
            ],
            'phone' => [
                'required',
                'string',
                'max:25',
                function ($attribute, $value, $fail) use (&$normalizedPhone) {
                    $check = self::normalizeAndValidateIndoPhone((string) $value);
                    if (!$check['valid'] || !$check['normalized']) {
                        return $fail($check['error'] ?? 'Nomor HP / WhatsApp tidak valid.');
                    }
                    $normalizedPhone = $check['normalized'];
                    if (User::where('phone', $normalizedPhone)->exists()) {
                        return $fail('Nomor HP / WhatsApp ini sudah terdaftar pada akun lain.');
                    }
                },
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ], [
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi minimal 8 karakter serta mengandung kombinasi huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        return response()->json([
            'ok' => true,
            'normalized_phone' => $normalizedPhone,
            'email' => strtolower(trim($data['email'])),
        ]);
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $normalizedPhone = $request->normalizedPhone();
        $email = strtolower(trim($data['email']));

        if (self::isEmailAlreadyRegistered($email)) {
            return back()->withInput()->withErrors([
                'email' => 'Email ini sudah terdaftar. Silakan masuk atau gunakan menu Lupa Kata Sandi.',
            ]);
        }

        if ($normalizedPhone && User::where('phone', $normalizedPhone)->exists()) {
            return back()->withInput()->withErrors([
                'phone' => 'Nomor HP / WhatsApp ini sudah terdaftar pada akun lain.',
            ]);
        }

        $role = 'user';
        if (in_array($email, config('bengkel.owner_emails', []))) {
            $role = 'owner';
        } elseif (in_array($email, config('bengkel.admin_emails', []))) {
            $role = 'admin';
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'phone' => $normalizedPhone,
            'password' => Hash::make($data['password']),
            'role' => $role,
        ]);

        $this->auditLogger->log(
            request: $request,
            action: "Pengguna baru mendaftar: {$user->name} ({$user->email})",
            target: 'Registrasi Pengguna #' . $user->id,
            auditableType: User::class,
            auditableId: $user->id,
            oldValues: null,
            newValues: [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
            ],
            userId: $user->id,
        );

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di Bengkel OG.');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function issueResetToken(ForgotPasswordTokenRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();
        if (!$user) {
            return response()->json([
                'message' => 'Email tersebut tidak terdaftar pada sistem Bengkel OG.',
            ], 422);
        }

        $expires = $this->passwordResetTokenService->generateExpiresTimestamp();

        return response()->json([
            'token' => $this->passwordResetTokenService->generate($user, $expires),
            'expires' => $expires,
            'name' => $user->name,
        ]);
    }

    public function showResetForm(Request $request)
    {
        $email = strtolower(trim((string) $request->query('email', '')));
        $expires = (string) $request->query('expires', '');
        $token = (string) $request->query('token', '');
        $isValidLink = $this->passwordResetTokenService->verifyByEmail($email, $token, $expires);

        return view('auth.reset', [
            'email' => $email,
            'expires' => $expires,
            'token' => $token,
            'isValidLink' => $isValidLink,
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->firstOrFail();

        abort_unless(
            $this->passwordResetTokenService->verify(
                $user,
                (string) $data['token'],
                $data['expires'],
                (string) $data['email']
            ),
            403,
            'Tautan reset tidak valid atau sudah kedaluwarsa.'
        );

        $user->update(['password' => Hash::make($data['password'])]);

        $this->auditLogger->log(
            request: $request,
            action: "Mengatur ulang kata sandi via tautan email: {$user->name}",
            target: 'User #' . $user->id,
            auditableType: User::class,
            auditableId: $user->id,
            userId: $user->id,
        );

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function switchLang(string $locale)
    {
        if (in_array($locale, ['id', 'en'])) {
            session(['locale' => $locale]);
        }
        return back();
    }
}