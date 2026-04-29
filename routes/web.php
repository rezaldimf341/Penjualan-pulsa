<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\SocialLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('portfolios', PortfolioController::class);
    Route::patch('portfolios/{portfolio}/toggle', [PortfolioController::class, 'toggleStatus'])->name('portfolios.toggle');
    
    Route::get('social', [SocialLinkController::class, 'index'])->name('social.index');
    Route::post('social', [SocialLinkController::class, 'store'])->name('social.store');
    Route::put('social/{socialLink}', [SocialLinkController::class, 'update'])->name('social.update');
    Route::delete('social/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social.destroy');
});