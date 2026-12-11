<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function switchLang($locale)
    {
        if (in_array($locale, ['id', 'en'])) {
            session(['locale' => $locale]);
        }
        return back();
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user) {
            $isOwnerEmail = in_array(strtolower($user->email), array_map('strtolower', config('bengkel.owner_emails', [])));

            $valid = ($user->role === 'owner' || $isOwnerEmail)
                ? Hash::check($data['password'], $user->password)
                : ($data['password'] === $user->password || Hash::check($data['password'], $user->password));

            if ($valid) {
                // Sinkronkan role jika email baru ditambahkan ke config/bengkel.php
                if ($isOwnerEmail && $user->role !== 'owner') {
                    $user->update([
                        'role' => 'owner',
                        'password' => Hash::make($data['password']),
                        'owner_pin' => $user->owner_pin ?? Hash::make(config('bengkel.default_owner_pin', '123456')),
                    ]);
                }

                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();
                return redirect()->intended(route('dashboard'));
            }
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        $emailLower = strtolower($data['email']);
        $isOwner = in_array($emailLower, array_map('strtolower', config('bengkel.owner_emails', [])));
        $isAdmin = in_array($emailLower, array_map('strtolower', config('bengkel.admin_emails', [])));

        $role = $isOwner ? 'owner' : ($isAdmin ? 'admin' : 'user');

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $role,
            'vibration_enabled' => true,
            // Owner di-Hash aman, selain Owner disimpan plain
            'password' => $isOwner ? Hash::make($data['password']) : $data['password'],
            'owner_pin' => $isOwner ? Hash::make(config('bengkel.default_owner_pin', '123456')) : null,
        ]);

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Akun berhasil diverifikasi dan dibuat!');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => 'required|min:6|confirmed',
        ]);

        $expectedToken = hash_hmac('sha256', strtolower($data['email']), config('app.key'));
        if (!hash_equals($expectedToken, $data['token'])) {
            return back()->withErrors(['email' => 'Tautan verifikasi tidak valid. Silakan kirim ulang link dari halaman profil atau lupa sandi.']);
        }

        $user = User::where('email', $data['email'])->first();
        $user->update([
            'password' => $user->isOwner() ? Hash::make($data['password']) : $data['password'],
        ]);

        if (auth()->check()) {
            return redirect()->route('profile')->with('success', 'Kata sandi akun berhasil diperbarui!');
        }

        return redirect()->route('login')->with('success', 'Kata sandi baru berhasil disimpan! Silakan masuk.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}