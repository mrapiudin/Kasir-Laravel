<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        
        if (!in_array($user->role, $roles)) {
            // Redirect based on user role if they don't have access
            if ($user->role === 'admin') {
                return redirect('/admin-dashboard')->with('error', 'Akses ditolak.');
            } elseif ($user->role === 'staff') {
                return redirect('/staff-dashboard')->with('error', 'Akses ditolak.');
            }
            
            return redirect('/login');
        }

        return $next($request);
    }
}
