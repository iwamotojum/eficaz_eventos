<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\EventSubscribersController;
use App\Http\Controllers\MyRegistrationsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('events.index'));

Route::resource('events', EventController::class);

Route::middleware('auth')->group(function (): void {
    Route::get('/events/{event}/subscribers', [EventSubscribersController::class, 'index'])
        ->name('events.subscribers');

    Route::post('/events/{event}/subscribe', [SubscriptionController::class, 'store'])
        ->name('events.subscribe');

    Route::delete('/subscriptions/{subscription}', [SubscriptionController::class, 'destroy'])
        ->name('subscriptions.destroy');

    Route::get('/my-registrations', [MyRegistrationsController::class, 'index'])
        ->name('my-registrations');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', fn () => redirect()->route('events.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/auth.php';
