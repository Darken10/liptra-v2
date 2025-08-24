<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

// Callbacks de paiement (placeholders)
Route::prefix('process-payment/{ticket}/{provider}')->name('payment.')->group(function () {
    Route::get('success', function () {
        // TODO: implémenter la confirmation succès
        return view('payment.success');
    })->name('success');

    Route::get('cancel', function () {
        // TODO: implémenter l'annulation
        return view('payment.cancel');
    })->name('cancel');

    Route::match(['get', 'post'], 'callback', function () {
        // TODO: implémenter le traitement asynchrone provider
        return response()->noContent();
    })->name('callback');
});

// Pages de validation (placeholders)
Route::prefix('validation')->name('validation.')->group(function () {
    Route::view('/', 'validation.index')->name('index');
    Route::view('/scan', 'validation.scan')->name('scan');
});

require __DIR__.'/auth.php';
