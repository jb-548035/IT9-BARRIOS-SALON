<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('services', ServiceController::class);
    Route::get('/appointments/export/csv',
        [AppointmentController::class, 'exportCSV'])
        ->name('appointments.export.csv');

    Route::get('/appointments/export/pdf',
        [AppointmentController::class, 'exportPDF'])
        ->name('appointments.export.pdf');
    Route::resource('appointments', AppointmentController::class);
    Route::resource('payments', PaymentController::class);
});

require __DIR__.'/auth.php';
