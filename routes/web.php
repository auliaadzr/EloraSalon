<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeAreaController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeScheduleController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman publik (pelanggan, tanpa login)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/cabang', [PublicController::class, 'branches'])->name('branches');
Route::get('/layanan', [PublicController::class, 'services'])->name('services');

// Reservasi pelanggan (tanpa login)
Route::get('/reservasi', [BookingController::class, 'create'])->name('reservation.create');
Route::get('/reservasi/jam', [BookingController::class, 'slots'])->name('reservation.slots');
Route::post('/reservasi', [BookingController::class, 'store'])->name('reservation.store');
Route::get('/reservasi/{bookingCode}', [BookingController::class, 'show'])
    ->where('bookingCode', 'ELR-[0-9]{8}-[A-Z0-9]{6}')
    ->name('reservation.show');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Area Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::resource('branches', BranchController::class);
        Route::resource('services', ServiceController::class)->except('show');
        Route::resource('employees', EmployeeController::class);
        Route::resource('users', UserController::class)->except('show');
        Route::resource('schedules', EmployeeScheduleController::class)->except('show');

        Route::resource('reservations', ReservationController::class)->only(['index', 'show']);
        Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])
            ->name('reservations.status');
        Route::patch('/reservations/{reservation}/assign', [ReservationController::class, 'assign'])
            ->name('reservations.assign');
    });

// Area Pegawai
Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'employee'])->name('dashboard');

        Route::resource('reservations', ReservationController::class)->only(['index', 'show']);
        Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])
            ->name('reservations.status');

        Route::get('/schedule', [EmployeeAreaController::class, 'schedule'])->name('schedule.index');
        Route::get('/services', [EmployeeAreaController::class, 'services'])->name('services.index');
    });