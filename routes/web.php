<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SwimEventController;
use App\Http\Controllers\SwimmerController;

Route::get('/', [SwimEventController::class, 'home'])->name('home');

Route::get('/swimmers', [SwimmerController::class, 'index'])->name('swimmers.index');
Route::get('/swimmers/create', [SwimmerController::class, 'create'])->name('swimmers.create');
Route::get('/swimmers/{id}', [SwimmerController::class, 'show'])->whereNumber('id')->name('swimmers.show');
Route::post('/swimmers', [SwimmerController::class, 'store'])->name('swimmers.store');
Route::get('/swimmers/{id}/edit', [SwimmerController::class, 'edit'])->whereNumber('id')->name('swimmers.edit');
Route::put('/swimmers/{id}', [SwimmerController::class, 'update'])->whereNumber('id')->name('swimmers.update');
Route::delete('/swimmers/{id}', [SwimmerController::class, 'destroy'])->whereNumber('id')->name('swimmers.destroy');

Route::get('/swimming-events', [SwimEventController::class, 'index'])->name('events.index');
Route::get('/swimming-events/create', [SwimEventController::class, 'create'])->name('events.create');
Route::get('/swimming-events/{id}-{slug}', [SwimEventController::class, 'show'])->whereNumber('id')->name('events.show');
Route::post('/swimming-events', [SwimEventController::class, 'store'])->name('events.store');
Route::get('/swimming-events/{id}/edit', [SwimEventController::class, 'edit'])->whereNumber('id')->name('events.edit');
Route::put('/swimming-events/{id}', [SwimEventController::class, 'update'])->whereNumber('id')->name('events.update');
Route::delete('/swimming-events/{id}', [SwimEventController::class, 'destroy'])->whereNumber('id')->name('events.destroy');

Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
Route::get('/registrations/create', [RegistrationController::class, 'create'])->name('registrations.create');
Route::get('/registrations/{id}', [RegistrationController::class, 'show'])->whereNumber('id')->name('registrations.show');
Route::post('/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
Route::get('/registrations/{id}/edit', [RegistrationController::class, 'edit'])->whereNumber('id')->name('registrations.edit');
Route::put('/registrations/{id}', [RegistrationController::class, 'update'])->whereNumber('id')->name('registrations.update');
Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy'])->whereNumber('id')->name('registrations.destroy');
