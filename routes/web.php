<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\UsersController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/users/get-users', [UsersController::class, 'getUsers']);
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::post('/users/store', [UsersController::class, 'store']);
    Route::get('/users/add', [UsersController::class, 'create'])->name('users.add');
    Route::put('/users/update/{id}', [UsersController::class, 'update']);
    Route::get('/users/edit/{id}', [UsersController::class, 'edit'])->name('users.edit');
    Route::delete('/users/delete/{id}', [UsersController::class, 'destroy']);
});
require __DIR__.'/settings.php';
