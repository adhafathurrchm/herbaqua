<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Throwable;

class AccountController extends Controller
{
    public function index()
    {
        $users = DB::table('login')->select('user')->orderBy('user')->get();
        $currentUser = session('aquadmin_user');

        return view('aquadmin.accounts.index', compact('users', 'currentUser'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_.-]+$/', 'unique:login,user'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'user.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.',
            'user.unique' => 'Username sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $this->ensurePasswordColumnLength();

        DB::table('login')->insert([
            'user' => trim($validated['user']),
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('aquadmin.accounts.index')
            ->with('status', "Akun admin '{$validated['user']}' berhasil dibuat.");
    }

    public function updatePassword(Request $request, string $username)
    {
        if (!DB::table('login')->where('user', $username)->exists()) {
            abort(404);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $this->ensurePasswordColumnLength();

        DB::table('login')
            ->where('user', $username)
            ->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('aquadmin.accounts.index')
            ->with('status', "Password untuk akun '{$username}' berhasil diperbarui.");
    }

    public function destroy(Request $request, string $username)
    {
        $currentUser = (string) $request->session()->get('aquadmin_user');

        if ($username === $currentUser) {
            return redirect()->route('aquadmin.accounts.index')
                ->withErrors(['user' => 'Tidak dapat menghapus akun yang sedang aktif login.']);
        }

        $totalAdmins = DB::table('login')->count();
        if ($totalAdmins <= 1) {
            return redirect()->route('aquadmin.accounts.index')
                ->withErrors(['user' => 'Minimal harus ada satu akun admin yang tersisa.']);
        }

        DB::table('login')->where('user', $username)->delete();

        return redirect()->route('aquadmin.accounts.index')
            ->with('status', "Akun admin '{$username}' berhasil dihapus.");
    }

    private function ensurePasswordColumnLength(): void
    {
        try {
            $driver = DB::connection()->getDriverName();
            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                DB::statement('ALTER TABLE `login` MODIFY `password` VARCHAR(255) NOT NULL');
            }
        } catch (Throwable $e) {
            // Ignore if already altered or lacking DDL privileges
        }
    }
}
