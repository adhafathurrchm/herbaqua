<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AquadminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $username = $request->session()->get('aquadmin_user');

        if (!is_string($username) || $username === '') {
            return redirect()->route('aquadmin.login');
        }

        if (!Schema::hasTable('login')) {
            $request->session()->forget('aquadmin_user');
            return redirect()->route('aquadmin.login');
        }

        $exists = DB::table('login')->where('user', $username)->exists();
        if (!$exists) {
            $request->session()->forget('aquadmin_user');
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('aquadmin.login')
                ->withErrors(['user' => 'Sesi admin tidak valid atau akun telah dihapus.']);
        }

        return $next($request);
    }
}
