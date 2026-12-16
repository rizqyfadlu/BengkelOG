<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\AuditLog;

class AuthController extends Controller
{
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

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $normalizedPhone = null;

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'email:rfc',
                'max:60',
                'unique:users,email',
                function ($attribute, $value, $fail) {
                    $parts = explode('@', strtolower(trim($value)));
                    if (count($parts) !== 2) {
                        return $fail('Alamat email tidak valid.');
                    }
                    [$local, $domain] = $parts;

                    if (strlen($local) < 4 || strlen($local) > 30) {
                        return $fail('Alamat email tidak valid.');
                    }

                    $allowedDomains = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com', 'live.com'];
                    $isOfficialTld = preg_match('/\.(ac\.id|sch\.id|go\.id|or\.id|co\.id)$/', $domain);
                    if (!in_array($domain, $allowedDomains) && !$isOfficialTld) {
                        return $fail('Gunakan penyedia email pribadi atau institusi yang resmi.');
                    }

                    $lettersOnly = preg_replace('/[^a-z]/', '', $local);
                    if (strlen($lettersOnly) < 3 || preg_match('/(.)\1{3,}/', $local) || preg_match('/(asdf|qwer|zxcv|hjkl|yuio|123456|abcdef|testing|spam|fake|dummy|asal)/i', $local) || preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/i', $lettersOnly)) {
                        return $fail('Alamat email tidak valid atau tidak dapat digunakan.');
                    }
                },
            ],
            'phone' => [
                'required',
                'string',
                'max:25',
                function ($attribute, $value, $fail) use (&$normalizedPhone) {
                    $check = self::normalizeAndValidateIndoPhone($value);
                    if (!$check['valid'] || !$check['normalized']) {
                        return $fail($check['error'] ?? 'Nomor HP / WhatsApp tidak valid.');
                    }
                    $normalizedPhone = $check['normalized'];
                    if (User::where('phone', $normalizedPhone)->exists()) {
                        return $fail('Nomor HP / WhatsApp ini sudah terdaftar.');
                    }
                },
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ], [
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi wajib diawali huruf kapital, mengandung huruf kecil, dan minimal 1 angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = strtolower(trim($data['email']));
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

        try {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => "Pengguna baru mendaftar: {$user->name} ({$user->email})",
                'target' => 'Registrasi Pengguna #' . $user->id,
                'ip_address' => $this->getRealIp($request),
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan registrasi jika log bermasalah
        }

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di Bengkel OG.');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', [
            'email' => (string) $request->query('email', ''),
            'token' => (string) $request->query('token', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => [
                'required',
                'min:8',
                'regex:/^[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi wajib diawali huruf kapital, mengandung huruf kecil, dan minimal 1 angka.',
        ]);

        $expectedToken = hash_hmac('sha256', strtolower(trim((string) $request->email)), (string) config('app.key'));
        if (!hash_equals($expectedToken, (string) $request->token)) {
            return back()->withErrors(['email' => 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa.']);
        }

        $user = User::where('email', strtolower(trim($request->email)))->firstOrFail();
        $user->update(['password' => Hash::make($request->password)]);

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