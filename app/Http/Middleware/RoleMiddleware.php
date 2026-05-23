<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login.page');
        }

        if (! in_array(Auth::user()->role, $roles, true)) {
            $adminRoles = ['admin', 'super_admin', 'admin_umum', 'admin_anak', 'admin_teater'];

            return ! in_array(Auth::user()->role, $adminRoles, true)
                ? redirect()->route('booking.input')->withErrors(['role' => 'Akses dibatasi untuk role Anda.'])
                : redirect()->route('dashboard')->withErrors(['role' => 'Akses dibatasi untuk role Anda.']);
        }

        return $next($request);
    }
}
