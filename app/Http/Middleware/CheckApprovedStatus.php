<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckApprovedStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) return redirect()->route('register');
        $user = Auth::user();
        if ($user->isAdmin()) return $next($request);
        if ($user->status !== 'approved') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('register')
                ->withErrors(['email' => $user->status === 'pending' ? 'Akun masih menunggu persetujuan admin.' : 'Akun ditolak. Hubungi admin.']);
        }
        return $next($request);
    }
}