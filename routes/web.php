<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminCarController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

/* ── PUBLIC ── */
Route::get('/',           [HomeController::class, 'index'])->name('home');
Route::get('/cars',       [CarController::class,  'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class,  'show'])->name('cars.show');

/* ── AUTH ── */
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/* ── CLIENT DASHBOARD ── */
Route::middleware(['auth', 'is.client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard',           [ClientDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservations',        [ClientDashboardController::class, 'reservations'])->name('reservations');
    Route::get('/profile',             [ClientDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile',             [ClientDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password',            [ClientDashboardController::class, 'updatePassword'])->name('password.update');
    Route::post('/notifications/read', [ClientDashboardController::class, 'markNotificationsRead'])->name('notifications.read');
});

/* ── RESERVATIONS (client) ── */
Route::middleware(['auth', 'is.client'])->group(function () {
    Route::get('/reservation/create/{car}',          [ReservationController::class, 'create'])->name('reservation.create');
    Route::post('/reservation/store',                [ReservationController::class, 'store'])->name('reservation.store');
    Route::post('/reservation/check-availability',   [ReservationController::class, 'checkAvailability'])->name('reservation.check');
    Route::post('/reservation/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservation.cancel');
});

/* ── ADMIN ── */
Route::middleware(['auth', 'is.admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    /* Cars — NOTE: specific routes MUST come before {car} wildcard */
    Route::get('/cars',                     [AdminCarController::class, 'index'])->name('cars.index');
    Route::get('/cars/create',              [AdminCarController::class, 'create'])->name('cars.create');
    Route::post('/cars',                    [AdminCarController::class, 'store'])->name('cars.store');
    Route::delete('/cars/images/{image}',   [AdminCarController::class, 'deleteImage'])->name('cars.image.delete');
    Route::get('/cars/{car}',               [AdminCarController::class, 'show'])->name('cars.show');
    Route::get('/cars/{car}/edit',          [AdminCarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{car}',               [AdminCarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{car}',             [AdminCarController::class, 'destroy'])->name('cars.destroy');
    Route::patch('/cars/{car}/featured',     [AdminCarController::class, 'toggleFeatured'])->name('cars.toggle-featured');

    /* Reservations */
    Route::get('/reservations',                          [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reservation}',            [AdminReservationController::class, 'show'])->name('reservations.show');
    Route::post('/reservations/{reservation}/confirm',   [AdminReservationController::class, 'confirm'])->name('reservations.confirm');
    Route::post('/reservations/{reservation}/cancel',    [AdminReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::post('/reservations/{reservation}/terminate', [AdminReservationController::class, 'terminate'])->name('reservations.terminate');

    /* Users */
    Route::get('/users',               [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}',        [AdminUserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle',[AdminUserController::class, 'toggleStatus'])->name('users.toggle');
    Route::delete('/users/{user}',     [AdminUserController::class, 'destroy'])->name('users.destroy');
});
