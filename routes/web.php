<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

// Route::get('dashboard', function () {
//     return Inertia::render('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// require __DIR__.'/settings.php';



use App\Http\Controllers\TaskController;

// Route::resource('tasks', TaskController::class);

Route::middleware('api')->group(function () {
    Route::resource('tasks', TaskController::class);
});

use App\Http\Controllers\ArtistController;

Route::resource('/artists', ArtistController::class);
