<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Admin → dashboard admin
            if ($user->role === 'admin' || $user->email === 'admin@pulsaku.com') {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            // Member approved → homepage
            if ($user->status === 'approved') {
                return redirect()->intended(route('home'));
            }
            
            // Member pending/rejected → tetap di login dengan pesan
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda belum disetujui. Hubungi admin.']);
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'min:6'],
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email'    => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min'   => 'Password minimal 6 karakter',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            
            $user = Auth::user();
            
            // Admin bypass
            if ($user->role === 'admin' || $user->email === 'admin@pulsaku.com') {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }

            // Member pending
            if ($user->status === 'pending') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda masih menunggu persetujuan admin.',
                ])->with('info', 'Silakan tunggu email konfirmasi dari admin.');
            }

            // Member rejected
            if ($user->status === 'rejected') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda ditolak. Silakan hubungi admin.',
                ]);
            }

            // ✅ Member approved → redirect ke homepage
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // ✅ Redirect ke register (konsisten dengan alur guest)
        return redirect()->route('register')
            ->with('success', 'Anda telah keluar. Silakan login atau daftar untuk melanjutkan.');
    }
}