<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('profile'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman profil
    public function profile()
    {
        return view('auth.profile');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }
    public function showForgotPassword()
    {
       return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
        'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
        $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
        ? back()->with('success', 'Tautan reset password berhasil dibuat. Periksa log aplikasi.')
        : back()->withErrors(['email' => 'Email tidak ditemukan.']);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login.')
        : back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.']);
    }
}
