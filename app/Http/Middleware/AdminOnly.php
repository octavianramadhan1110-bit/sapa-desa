<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Memastikan pengguna yang login memiliki peran Admin Desa.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->attributes->get('auth_user');

        if (! $user && $request->session()->has('user_id')) {
            $user = User::find($request->session()->get('user_id'));
        }

        if (! $user || $user->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin Desa.');
        }

        return $next($request);
    }
}
