<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'show'])->name('dashboard');
    Route::livewire('admin','pages::category.index')->name('category.index');
    Route::livewire('field', 'pages::field.index')->name('field.index');
    Route::livewire('booking', 'booking.index')->name('booking.index');
    Route::livewire('payment', 'payment.index')->name('payment.index');
});


require __DIR__.'/settings.php';
