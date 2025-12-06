<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FieldController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Daftar Lapangan (user & guest)
Route::get('/fields', [FieldController::class, 'index'])->name('fields.index');
Route::get('/fields/{field}', [FieldController::class, 'show'])->name('fields.show');

use App\Http\Controllers\DashboardController;
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


use App\Http\Controllers\BookingController;


// Booking user
Route::middleware('auth')->group(function () {
    Route::get('/profile', function() {
        return view('profile.show');
    })->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
});


// Admin routes
use App\Http\Controllers\Admin\FieldController as AdminFieldController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ReportController;

Route::middleware(['auth', 'IsAdmin'])->prefix('admin')->name('admin.')->group(function() {
    // Kelola Lapangan
    Route::resource('fields', AdminFieldController::class)->names([
        'index' => 'fields.index',
        'create' => 'fields.create',
        'store' => 'fields.store',
        'show' => 'fields.show',
        'edit' => 'fields.edit',
        'update' => 'fields.update',
        'destroy' => 'fields.destroy',
    ]);
    // Kelola Booking
    Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'destroy'])->names([
        'index' => 'bookings.index',
        'show' => 'bookings.show',
        'destroy' => 'bookings.destroy',
    ]);
    // Laporan Booking
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.exportPdf');
    Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.exportPdf');
});

require __DIR__.'/auth.php';
