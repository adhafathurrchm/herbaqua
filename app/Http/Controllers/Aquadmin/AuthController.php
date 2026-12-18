<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $sessionUser = $request->session()->get('aquadmin_user');
        if (is_string($sessionUser) && $sessionUser !== '' && Schema::hasTable('login')) {
            if (DB::table('login')->where('user', $sessionUser)->exists()) {
                return redirect()->route('aquadmin.dashboard');
            }
        }

        return view('aquadmin.auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'user' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $username = trim($validated['user']);
        $password = $validated['password'];
        $throttleKey = 'aquadmin-login:' . mb_strtolower($username) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return response()->view('aquadmin.auth.login', [
                'throttleError' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ], 429);
        }

        if (!Schema::hasTable('login')) {
            return back()->withErrors(['user' => 'Tabel akun admin belum tersedia.']);
        }

        $account = DB::table('login')->where('user', $username)->first();
        $valid = false;

        if ($account) {
            $storedHash = (string) $account->password;
            if (str_starts_with($storedHash, '$2y$')
                || str_starts_with($storedHash, '$2a$')
                || str_starts_with($storedHash, '$argon2')) {
                $valid = Hash::check($password, $storedHash);
            } elseif (strlen($storedHash) === 32 && ctype_xdigit($storedHash)) {
                $valid = hash_equals(strtolower($storedHash), md5($password));
                if ($valid) {
                    try {
                        $driver = DB::connection()->getDriverName();
                        if (in_array($driver, ['mysql', 'mariadb'], true)) {
                            DB::statement('ALTER TABLE `login` MODIFY `password` VARCHAR(255) NOT NULL');
                        }
                        DB::table('login')
                            ->where('user', $account->user)
                            ->update(['password' => Hash::make($password)]);
                    } catch (Throwable $e) {
                        // Keep login working if legacy column/permission cannot be altered during FTP deploy
                    }
                }
            }
        }

        if (!$valid) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('user'))
                ->withErrors(['user' => 'Username atau password tidak sesuai.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put('aquadmin_user', $account->user);

        return redirect()->route('aquadmin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('aquadmin_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('aquadmin.login')
            ->with('status', 'Anda telah keluar dari panel admin.');
    }
}
