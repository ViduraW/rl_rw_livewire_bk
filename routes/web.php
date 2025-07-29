<?php

use App\Models\User;
use App\Models\Vehicle;
use Livewire\Volt\Volt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\FileServeController;
use App\Http\Controllers\AgreementsController;
use App\Http\Controllers\VehicleReviewController;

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

Route::view('vehicle/create', 'vehicles.create')
    ->middleware(['auth', 'verified'])
    ->name('vehicles.create');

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

// Route::get('/users/search', function (Request $request) {
//     Log::info('Search request received', ['search' => $request->search]);
//     return User::where('name', 'like', '%' . $request->search . '%')
//         // ->where('role', 'driver')
//         ->get(['id', 'name']);
// })
//     ->middleware(['auth', 'verified'])
//     ->name('users.search');

Route::view('assignments', 'assignments.index')
    ->middleware(['auth', 'verified'])
    ->name('assignments.index');

Volt::route('assignment/{agreement}/checkout', 'assignments.create-checkout')
    ->middleware(['auth', 'verified'])
    ->name('assignment.checkout');

Route::view('assignment/in-out', 'assignments.in-out-vehicles')
    ->middleware(['auth', 'verified'])
    ->name('assignments.in-out-vehicles');

Route::view('assignment/in-vehicles', 'assignments.in-vehicles')
    ->middleware(['auth', 'verified'])
    ->name('assignments.in-vehicles');

Route::view('assignment/out-vehicles', 'assignments.out-vehicles')
    ->middleware(['auth', 'verified'])
    ->name('assignments.out-vehicles');

Volt::route('assignment/{vehicleassignment}/checkin', 'assignments.create-checkin')
    ->middleware(['auth', 'verified'])
    ->name('assignment.checkin');

Route::view('vehicle-reviews', 'vehicle-review.index')
    ->middleware(['auth', 'verified'])
    ->name('vehicle-review.index');

// Get data for searchable select input
Route::get('/vehicles/search', function (Request $request) {
    // Log::info('Search request received', ['search' => $request->search]);
    return Vehicle::where('reg_number', 'like', '%' . $request->search . '%')
        ->get()
        ->map(function ($vehicle) {
            return [
                'id' => $vehicle->id,
                'reg_brand' => $vehicle->brand . ' ' . $vehicle->model . ' ' . $vehicle->reg_number,
            ];
        });
})
    ->middleware(['auth', 'verified'])
    ->name('vehicles.search');

Route::get('/review-vehicles/search', [VehicleReviewController::class, 'search_review_vehicle'])
    ->middleware(['auth', 'verified'])
    ->name('review-vehicles.search');

Route::get('/available-vehicles/search', [AgreementsController::class, 'search_vehicle'])
    ->middleware(['auth', 'verified'])
    ->name('available-vehicles.search');

Route::get('/available-drivers/search', [AgreementsController::class, 'search_driver'])
    ->middleware(['auth', 'verified'])
    ->name('available-drivers.search');

// Get local images
Route::get('driver-license/{filename}', [FileServeController::class, 'driverLicense'])
    ->where('filename', '.*')
    ->middleware(['auth', 'verified'])
    ->name('driver-license');

Route::get('vehicle-image/{filename}', [FileServeController::class, 'vehicleImage'])
    ->where('filename', '.*')
    ->middleware(['auth', 'verified'])
    ->name('vehicle-image');

Volt::route('vehicle/{vehicle}/edit', 'vehicles.edit-vehicle')
    ->middleware(['auth', 'verified'])
    ->name('vehicles.edit');

//Route::get('/test-mail', [TestController::class, 'sendTestEmail']);

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
