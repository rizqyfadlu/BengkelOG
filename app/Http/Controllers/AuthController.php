<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\AuditLogger;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {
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
                        return $fail('Format email tidak valid.');
                    }
                    [$local, $domain] = $parts;

                    if (strlen($local) < 4 || strlen($local) > 30) {
                        return $fail('Panjang username email harus antara 4 sampai 30 karakter.');
                    }

                    $allowedDomains = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com', 'live.com'];
                    $isOfficialTld = preg_match('/\.(ac\.id|sch\.id|go\.id|or\.id|co\.id)$/', $domain);
                    if (!in_array($domain, $allowedDomains) && !$isOfficialTld) {
                        return $fail('Gunakan penyedia email resmi (@gmail.com, @yahoo.com, @outlook.com, @icloud.com, atau domain kampus/instansi).');
                    }

                    $lettersOnly = preg_replace('/[^a-z]/', '', $local);
                    if (strlen($lettersOnly) < 3 || preg_match('/(.)\1{3,}/', $local) || preg_match('/(asdf|qwer|zxcv|hjkl|yuio|123456|abcdef|testing|spam|fake|dummy|asal)/i', $local) || preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/i', $lettersOnly)) {
                        return $fail('Alamat email terdeteksi tidak wajar / asal-asalan.');
                    }
                },
            ],
            'phone' => ['nullable', 'string', 'max:25'],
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
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi wajib diawali huruf kapital, mengandung huruf kecil, dan minimal 1 angka (contoh: Motor2026).',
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
            'phone' => $data['phone'] ?? null,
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
                'role' => $user->role,
            ],
            userId: $user->id,
        );

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di Bengkel OG.');
    }

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', [
            'email' => $request->query('email', ''),
            'token' => $request->query('token', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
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
            'password.regex' => 'Kata sandi wajib diawali huruf kapital, mengandung huruf kecil, dan minimal 1 angka (contoh: Motor2026).',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();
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