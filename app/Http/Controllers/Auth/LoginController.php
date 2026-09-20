<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DesaProfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Durasi lockout (dalam detik) setelah gagal login.
     * Ubah angka ini saja untuk mengubah durasi tunggu.
     * Contoh: 5 untuk 5 detik, 60 untuk 1 menit, 300 untuk 5 menit.
     */
    protected int $lockoutSeconds = 60;

    /**
     * Jumlah percobaan gagal yang diizinkan sebelum kena lockout.
     * 1 = sekali salah langsung kena tunggu.
     * 3 = boleh salah 3x dulu baru kena tunggu.
     */
    protected int $maxAttempts = 1;

    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $profil = DesaProfil::current();

        return view('auth.login', compact('profil'));
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        // 1. Validasi input dasar (termasuk wajib isi captcha)
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'g-recaptcha-response.required' => 'Silakan verifikasi captcha terlebih dahulu.',
        ]);

        // 2. Verifikasi captcha ke server Google
        if (! $this->verifyRecaptcha($request->input('g-recaptcha-response'))) {
            return back()
                ->withErrors(['email' => 'Verifikasi captcha gagal, silakan coba lagi.'])
                ->onlyInput('email');
        }

        // 3. Buat key unik untuk rate limiter (berdasarkan email + IP)
        $throttleKey = Str::lower($credentials['email']).'|'.$request->ip();

        // 4. Cek apakah sedang dalam masa lockout
        if (RateLimiter::tooManyAttempts($throttleKey, $this->maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors([
                    'email' => "Terlalu banyak percobaan gagal. Silakan coba lagi dalam {$seconds} detik.",
                ])
                ->onlyInput('email');
        }

        // 5. Coba proses login
        if (Auth::attempt(
            ['email' => $credentials['email'], 'password' => $credentials['password']],
            $request->boolean('remember')
        )) {
            // Login berhasil -> hapus catatan percobaan gagal
            RateLimiter::clear($throttleKey);

            $request->session()->regenerate();
            $request->session()->flash('login_success', true);

            return redirect()->intended(route('admin.dashboard'));
        }

        // 6. Login gagal -> catat percobaan gagal (mulai hitung mundur lockout)
        RateLimiter::hit($throttleKey, $this->lockoutSeconds);

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Verifikasi token reCAPTCHA ke server Google.
     */
    protected function verifyRecaptcha(?string $token): bool
    {
        if (empty($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => config('services.recaptcha.secret_key'),
                'response' => $token,
                'remoteip' => request()->ip(),
            ]);

            return $response->successful() && $response->json('success', false) === true;
        } catch (\Exception $e) {
            // Jika request ke Google gagal (misal server tidak ada internet),
            // anggap captcha gagal demi keamanan.
            return false;
        }
    }
}