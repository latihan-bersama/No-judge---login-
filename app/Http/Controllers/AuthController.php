<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /* ===================== LOGIN ===================== */
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string|min:6',
    ]);

    // 🔐 Rate limit key (IP + username)
    $rateKey = 'login|' . $request->ip() . '|' . strtolower($request->username);

    // 🚫 Terlalu banyak percobaan
    if (RateLimiter::tooManyAttempts($rateKey, 5)) {
        $seconds = RateLimiter::availableIn($rateKey);
        return back()
            ->withInput($request->only('username'))
            ->with('login_error', "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.");
    }

    // 1️⃣ Ambil user (query SEKALI saja)
    $user = User::where('username', strtolower($request->username))->first();

    /**
     * 2️⃣ Gabungkan pengecekan:
     * - user tidak ada
     * - password salah
     * (biar attacker nggak bisa nebak username)
     */
    if (!$user || !Hash::check($request->password, $user->password)) {

        RateLimiter::hit($rateKey, 60);

        // Jika user ada → hitung gagal login
        if ($user) {
            $user->increment('failed_attempts');

            // 🔒 Lock account otomatis
            if ($user->failed_attempts >= 5) {
                $user->update([
                    'locked_until' => now()->addMinutes(15)
                ]);

                return back()
                    ->withInput($request->only('username'))
                    ->with('login_error', 'Akun terkunci karena terlalu banyak percobaan login.');
            }
        }

        return back()
            ->withInput($request->only('username'))
            ->with('login_error', 'Username atau password salah.');
    }

    // 3️⃣ Cek apakah akun terkunci
    if ($user->locked_until && now()->lessThan($user->locked_until)) {
        $minutes = now()->diffInMinutes($user->locked_until);
        return back()
            ->withInput($request->only('username'))
            ->with('login_error', "Akun terkunci. Coba lagi dalam {$minutes} menit.");
    }

    // 4️⃣ Login sukses → reset semua counter
    $user->update([
        'failed_attempts' => 0,
        'locked_until'    => null,
    ]);

    RateLimiter::clear($rateKey);

    Auth::login($user, true);
    $request->session()->regenerate();

    return redirect()->route('dashboard')
        ->with('login_success', 'Login berhasil!');
}


    /* ===================== LOGOUT ===================== */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /* ===================== REGISTER ===================== */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('register_success', 'Registrasi berhasil. Silakan login.');
    }

    /* ===================== FORGOT PASSWORD ===================== */
    public function showForgotPassword()
    {
        return view('auth.forgot');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string'
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan.');
        }

        $token = Str::random(64);

        DB::table('password_resets')->updateOrInsert(
            ['username' => $user->username],
            ['token' => $token, 'created_at' => now()]
        );

        return redirect()->route('password.reset.show', [
            'username' => $user->username,
            'token'    => $token,
        ]);
    }

    /* ===================== RESET PASSWORD ===================== */
    public function showResetPasswordForm($username, $token)
    {
        $record = DB::table('password_resets')->where('username', $username)->first();

        if (!$record || $record->token !== $token || now()->diffInMinutes($record->created_at) > 60) {
            return redirect()->route('forgot.show')
                ->with('error', 'Token tidak valid atau kadaluarsa.');
        }

        return view('auth.show_token', compact('username', 'token'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'username'      => 'required|string',
            'token'         => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ]);

        $record = DB::table('password_resets')->where('username', $request->username)->first();

        if (!$record || $record->token !== $request->token) {
            return back()->with('error', 'Token tidak valid.');
        }

        if (now()->diffInMinutes($record->created_at) > 60) {
            return back()->with('error', 'Token kadaluarsa.');
        }

        $user = User::where('username', $request->username)->firstOrFail();

        $user->update([
            'password'        => Hash::make($request->password_baru),
            'failed_attempts' => 0,
            'locked_until'    => null,
        ]);

        DB::table('password_resets')->where('username', $request->username)->delete();

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login.');
    }

    /* ===================== UPDATE PASSWORD ===================== */
    public function editPassword()
    {
        return view('dashboard.edit');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        if (Hash::check($request->password_baru, $user->password)) {
            return back()->with('error', 'Password baru tidak boleh sama.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login ulang.');
    }

    /* ===================== DELETE ACCOUNT ===================== */
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah.');
        }

        $user->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
