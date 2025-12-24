<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Employee\TicketController;
use App\Http\Controllers\IT\ITTicketController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
});

Route::middleware(['auth', 'role:it_support'])->prefix('it')->name('it.')->group(function () {
    Route::get('/tickets', [ITTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{id}', [ITTicketController::class, 'show'])->name('tickets.show');
    Route::put('/tickets/{id}', [ITTicketController::class, 'update'])->name('tickets.update');
});
