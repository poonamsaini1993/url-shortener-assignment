<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// AUTH ROUTES
require __DIR__.'/auth.php';

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // DASHBOARD (ROLE BASED)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/dashboard/report', [DashboardController::class, 'downloadReport'])
        ->name('dashboard.report');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // SUPER ADMIN - COMPANY
    Route::middleware('role.check:SuperAdmin')->group(function () {
        Route::get('/companies', [CompanyController::class, 'index']);
        Route::get('/companies/create', [CompanyController::class, 'create']);
        Route::post('/companies', [CompanyController::class, 'store']);
    });

    // INVITATION (ALL AUTH USERS BUT WITH LOGIC INSIDE)
    Route::get('/invite', [InvitationController::class, 'create'])->name('invite.create');
    Route::post('/invite', [InvitationController::class, 'store'])->name('invite.store');

    // URL ROUTES
    Route::get('/urls', [ShortUrlController::class, 'index'])->name('urls.index');
    Route::get('/urls/export', [ShortUrlController::class, 'export'])->name('urls.export');

    Route::post('/urls', [ShortUrlController::class, 'store'])->name('urls.store');
    
    // PROTECTED REDIRECT
    Route::get('/r/{code}', [ShortUrlController::class, 'redirect'])->name('urls.redirect');
});

