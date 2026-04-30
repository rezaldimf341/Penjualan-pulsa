<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        if ($role === 'admin') {
            if ($user->role !== 'admin' && $user->email !== 'admin@pulsaku.com') {
                abort(403, 'Akses ditolak. Admin only.');
            }
        }
        
        return $next($request);
    }
}