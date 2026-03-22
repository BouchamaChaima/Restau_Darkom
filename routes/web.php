<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RepaController;
use App\Http\Controllers\HomeController;
use App\Http\Livewire\Category;
use Livewire\Livewire;
use App\Http\Controllers\menuController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TableController;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;

use App\Http\Controllers\DashboardController;

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logoutI', [LogoutController::class, 'logout'])->name('logoutI');

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


Route::get('/', HomeController::class);


Route::get('/menu', menuController::class);


Route::resource('reservations', ReservationController::class);

Route::middleware('auth')->group(function () {
    // Route for updating the user's profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('admin');
    Route::resource('tables', TableController::class);
    Route::resource('repas', RepaController::class);
})->middleware('admin');



//require __DIR__.'/auth.php';
Livewire::component('category', Category::class);
