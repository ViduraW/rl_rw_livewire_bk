<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('users', 'users.index')
    ->middleware(['auth', 'verified'])
    ->name('users.index');

Route::view('user/create', 'users.create')
    ->middleware(['auth', 'verified'])
    ->name('users.create');

Volt::route('user/{user}/edit', 'users.edit-user')
    ->middleware(['auth', 'verified'])
    ->name('users.edit');

Route::view('drivers', 'drivers.index')
    ->middleware(['auth', 'verified'])
    ->name('drivers.index');

Route::view('driver/create', 'drivers.create')
    ->middleware(['auth', 'verified'])
    ->name('drivers.create');

Volt::route('driver/{driver}/edit', 'drivers.edit-driver')
    ->middleware(['auth', 'verified'])
    ->name('drivers.edit');

Volt::route('driver/{driver}/view', 'drivers.view-driver')
    ->middleware(['auth', 'verified'])
    ->name('drivers.view');

Route::view('vehicles', 'vehicles.index')
    ->middleware(['auth', 'verified'])
    ->name('vehicles.index');

Route::view('agreements', 'aggrements.index')
    ->middleware(['auth', 'verified'])
    ->name('agreements.index');

Route::view('agreement/create', 'aggrements.create')
    ->middleware(['auth', 'verified'])
    ->name('agreements.create');

Route::view('tests', 'test')
    ->middleware(['auth', 'verified'])
    ->name('tests');

Route::view('ddr', 'aggrements.ddr-form')
    ->middleware(['auth', 'verified'])
    ->name('ddr');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
