<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManualAuth
{
    /**
     * Memastikan pengguna sudah login secara manual dan akunnya masih aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.']);
        }

        $user = User::find($userId);

        if (! $user || ! $user->is_active) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda tidak aktif atau tidak ditemukan. Silakan hubungi Admin Desa.']);
        }

        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
