<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi member
     */
    public function showRegisterForm()
    {
        // Jika sudah login & approved, redirect ke homepage
        if (auth()->check() && auth()->user()->status === 'approved') {
            return redirect()->intended(route('home'));
        }
        
        // Jika sudah login tapi pending, tampilkan pesan
        if (auth()->check() && auth()->user()->status === 'pending') {
            return redirect()->route('login')
                ->with('info', 'Akun Anda masih menunggu persetujuan admin.');
        }
        
        return view('auth.register');
    }

    /**
     * Proses registrasi member baru
     */
    public function register(Request $request)
    {
        // 1. Validasi input
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
        ], [
            'name.required'       => 'Nama lengkap wajib diisi',
            'email.required'      => 'Email wajib diisi',
            'email.email'         => 'Format email tidak valid',
            'email.unique'        => 'Email sudah terdaftar',
            'password.required'   => 'Password wajib diisi',
            'password.min'        => 'Password minimal 6 karakter',
            'password.confirmed'  => 'Konfirmasi password tidak cocok',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 2. Buat user baru dengan status pending
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'role'     => 'member',      // Default role
            'status'   => 'pending',     // Menunggu persetujuan admin
        ]);

        // 3. Fire event Registered (opsional, untuk listener email)
        event(new Registered($user));

        // 4. Redirect ke login dengan pesan informatif
        return redirect()->route('login')
            ->with('success', '✅ Pendaftaran berhasil!')
            ->with('info', 'Akun Anda berstatus "Menunggu Persetujuan". Admin akan memverifikasi dalam 1x24 jam. Silakan login setelah disetujui.');
    }
}