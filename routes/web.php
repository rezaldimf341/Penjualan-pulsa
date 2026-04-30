<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\PriceController;
use App\Http\Controllers\Admin\MemberController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES - PulsaKu (Register-First Flow)
|--------------------------------------------------------------------------
| Alur: Guest → /register → Pending → Admin Approve → Login → Homepage (/)
*/

// ═══════════════════════════════════════════════════════════════
// 🌐 GUEST ROUTES (Belum Login)
// ═══════════════════════════════════════════════════════════════

// ✅ Guest buka homepage → Redirect ke REGISTER
Route::get('/', function () {
    return redirect()->route('register')
        ->with('info', 'Silakan daftar akun terlebih dahulu untuk mengakses layanan PulsaKu.');
})->middleware('guest')->name('guest.home');

// Routes untuk guest (register & login)
Route::middleware('guest')->group(function () {
    
    // ✅ Register (UTAMA untuk guest)
    Route::get('register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register'])->name('register.submit');
    
    // Login (untuk yang sudah punya akun)
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');
    
});

// ═══════════════════════════════════════════════════════════════
// 🔐 AUTHENTICATED ROUTES
// ═══════════════════════════════════════════════════════════════

// Logout
Route::post('logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ═══════════════════════════════════════════════════════════════
// 👥 MEMBER AREA (Harus Login + Status Approved)
// ═══════════════════════════════════════════════════════════════

Route::middleware(['auth', 'approved'])->group(function () {
    
    // ✅ HOMEPAGE - Hanya untuk member approved
    Route::get('/', [HomeController::class, 'index'])->name('home');
    
    // Member Dashboard
    Route::get('/dashboard', [HomeController::class, 'userDashboard'])->name('user.dashboard');
    
    // Order Page
    Route::get('/order', [HomeController::class, 'orderPage'])->name('user.order');
    
    // History Page
    Route::get('/history', [HomeController::class, 'historyPage'])->name('user.history');
    
});

// ═══════════════════════════════════════════════════════════════
// 👑 ADMIN AREA
// ═══════════════════════════════════════════════════════════════

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('prices', PriceController::class);
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::patch('/members/{user}/approve', [MemberController::class, 'approve'])->name('members.approve');
    Route::patch('/members/{user}/reject', [MemberController::class, 'reject'])->name('members.reject');
    Route::patch('/members/bulk-approve', [MemberController::class, 'bulkApprove'])->name('members.bulk-approve');
    Route::patch('/members/bulk-reject', [MemberController::class, 'bulkReject'])->name('members.bulk-reject');
    Route::resource('portfolios', PortfolioController::class);
    Route::get('social', [SocialLinkController::class, 'index'])->name('social.index');
    Route::post('social', [SocialLinkController::class, 'store'])->name('social.store');
    Route::put('social/{socialLink}', [SocialLinkController::class, 'update'])->name('social.update');
    Route::delete('social/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social.destroy');
    
});