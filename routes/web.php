<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Главная страница — картотека авто
Route::get('/', [CarController::class, 'index'])->name('cars.index');

// Перенаправление со стандартного маршрута Breeze на главную
Route::get('/dashboard', function () {
    return redirect()->route('cars.index');
})->middleware('auth')->name('dashboard');


// Маршруты только для авторизованных пользователей
Route::middleware('auth')->group(function () {
    // Управление авто (проверка роли внутри контроллера)
    Route::resource('cars', CarController::class)->except(['index', 'show']);

    // Заявки на бронирование
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/cars/{car}/reserve', [ReservationController::class, 'store'])->name('cars.reserve');
    Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.status');
});

require __DIR__.'/auth.php';



