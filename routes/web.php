<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\MessageController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Admin Routes — /admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard overview
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Projects CRUD
    Route::resource('projects', ProjectController::class)->except(['show']);

    // Clients CRUD
    Route::resource('clients', ClientController::class)->except(['show']);

    // Contact Messages (read-only + delete + status)
    Route::get('messages',                  [MessageController::class, 'index'])       ->name('messages.index');
    Route::get('messages/{message}',        [MessageController::class, 'show'])        ->name('messages.show');
    Route::patch('messages/{message}/status',[MessageController::class, 'updateStatus'])->name('messages.status');
    Route::delete('messages/{message}',     [MessageController::class, 'destroy'])     ->name('messages.destroy');

    // Settings
    Route::get('settings',  [SettingController::class, 'index']) ->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});

/*
|--------------------------------------------------------------------------
| Legacy /dashboard route — backward compatibility
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')->name('legacy.admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
