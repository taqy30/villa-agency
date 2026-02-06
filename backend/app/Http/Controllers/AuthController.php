<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('site.home');
        }
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember', false);

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            // Redirect semua user ke halaman home blade
            return redirect()->intended(route('site.home'))->with('success', 'Selamat datang kembali!');
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password yang Anda masukkan salah.'],
        ]);
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('site.home');
        }
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role untuk user yang register
        ]);

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login untuk melanjutkan.');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('site.home')->with('success', 'Anda telah logout.');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        if (Auth::check()) {
            return redirect()->route('site.home');
        }
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar di sistem.',
        ]);

        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return back()->withErrors(['email' => 'Email tidak terdaftar di sistem.'])->withInput();
            }

            // Generate password reset token
            $token = Str::random(64);
            
            // Simpan token ke database (password_reset_tokens table)
            \DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]
            );

            // Kirim email reset password
            $user->notify(new ResetPasswordNotification($token));

            Log::info('Password reset link sent', [
                'email' => $user->email,
                'ip' => $request->ip(),
            ]);

            return back()->with('success', 'Link reset password telah dikirim ke email Anda. Silakan cek inbox email Anda.');

        } catch (\Exception $e) {
            Log::error('Failed to send password reset link', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['email' => 'Terjadi kesalahan saat mengirim email. Silakan coba lagi.'])->withInput();
        }
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm(Request $request, $token)
    {
        if (Auth::check()) {
            return redirect()->route('site.home');
        }

        // Cek apakah token valid
        $email = $request->query('email');
        
        if (!$email) {
            return redirect()->route('password.request')
                ->with('error', 'Link reset password tidak valid. Email tidak ditemukan.');
        }

        // Cek token di database
        $passwordReset = \DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$passwordReset) {
            return redirect()->route('password.request')
                ->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
        }

        // Verifikasi token
        if (!Hash::check($token, $passwordReset->token)) {
            return redirect()->route('password.request')
                ->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
        }

        // Cek apakah token sudah expired (60 menit)
        $tokenAge = now()->diffInMinutes($passwordReset->created_at);
        if ($tokenAge > 60) {
            \DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('password.request')
                ->with('error', 'Link reset password sudah kedaluwarsa. Silakan request link baru.');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Handle reset password request
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'token.required' => 'Token reset password wajib ada.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar di sistem.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            // Cek token di database
            $passwordReset = \DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->first();

            if (!$passwordReset) {
                return back()->withErrors(['email' => 'Link reset password tidak valid atau sudah kedaluwarsa.'])->withInput();
            }

            // Verifikasi token
            if (!Hash::check($request->token, $passwordReset->token)) {
                return back()->withErrors(['email' => 'Link reset password tidak valid atau sudah kedaluwarsa.'])->withInput();
            }

            // Cek apakah token sudah expired (60 menit)
            $tokenAge = now()->diffInMinutes($passwordReset->created_at);
            if ($tokenAge > 60) {
                \DB::table('password_reset_tokens')->where('email', $request->email)->delete();
                return back()->withErrors(['email' => 'Link reset password sudah kedaluwarsa. Silakan request link baru.'])->withInput();
            }

            // Update password user
            $user = User::where('email', $request->email)->first();
            $user->password = Hash::make($request->password);
            $user->save();

            // Hapus token dari database
            \DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            Log::info('Password reset successful', [
                'email' => $user->email,
                'ip' => $request->ip(),
            ]);

            return redirect()->route('login')
                ->with('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');

        } catch (\Exception $e) {
            Log::error('Failed to reset password', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['email' => 'Terjadi kesalahan saat mereset password. Silakan coba lagi.'])->withInput();
        }
    }
}

