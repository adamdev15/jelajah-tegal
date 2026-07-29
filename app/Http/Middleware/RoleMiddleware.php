<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($role === 'superadmin') {
            $admin = \App\Models\AdminUser::where('auth_id', $user->id)->first();
            if ($admin && $admin->role === 'superadmin' && $admin->is_active) {
                return $next($request);
            }
        } elseif ($role === 'admin') {
            $admin = \App\Models\AdminUser::where('auth_id', $user->id)->first();
            if ($admin && in_array($admin->role, ['admin', 'superadmin']) && $admin->is_active) {
                return $next($request);
            }
        } elseif ($role === 'mitra') {
            $mitra = \App\Models\MitraUser::where('user_id', $user->id)->first();
            if ($mitra) {
                return $next($request);
            }
        } elseif ($role === 'konsumen') {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }
}
