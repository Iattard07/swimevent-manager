<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwimmerController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/swimmers', [SwimmerController::class, 'index'])->name('swimmers.index');
Route::get('/swimmers/create', [SwimmerController::class, 'create'])->name('swimmers.create');
Route::get('/swimmers/{id}', [SwimmerController::class, 'show'])->whereNumber('id')->name('swimmers.show');
Route::post('/swimmers', [SwimmerController::class, 'store'])->name('swimmers.store');
Route::get('/swimmers/{id}/edit', [SwimmerController::class, 'edit'])->whereNumber('id')->name('swimmers.edit');
Route::put('/swimmers/{id}', [SwimmerController::class, 'update'])->whereNumber('id')->name('swimmers.update');
Route::delete('/swimmers/{id}', [SwimmerController::class, 'destroy'])->whereNumber('id')->name('swimmers.destroy');
