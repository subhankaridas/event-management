<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| ================= ADMIN ROUTES =================
|--------------------------------------------------------------------------
*/

/* -------- Admin Auth -------- */
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.post');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');

/* -------- Admin Protected -------- */
Route::middleware('admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Event CRUD
    Route::get('/events/create', [EventController::class, 'create'])
        ->name('admin.events.create');

    Route::post('/events/store', [EventController::class, 'store'])
        ->name('admin.events.store');

    Route::get('/events/{id}/edit', [EventController::class, 'edit'])
        ->name('admin.events.edit');

    Route::put('/events/{id}', [EventController::class, 'update'])
        ->name('admin.events.update');

    Route::delete('/events/{id}', [EventController::class, 'destroy'])
        ->name('admin.events.delete');
});

/*
|--------------------------------------------------------------------------
| ================= USER ROUTES =================
|--------------------------------------------------------------------------
*/

/* -------- User Auth -------- */
Route::get('/user/register', [UserAuthController::class, 'showRegister'])
    ->name('user.register');

Route::post('/user/register', [UserAuthController::class, 'register'])
    ->name('user.register.post');

Route::get('/user/login', [UserAuthController::class, 'showLogin'])
    ->name('user.login');

Route::post('/user/login', [UserAuthController::class, 'login'])
    ->name('user.login.post');

Route::post('/user/logout', [UserAuthController::class, 'logout'])
    ->name('user.logout');

/* -------- User Protected -------- */
Route::middleware('user')->group(function () {

    Route::get('/user/dashboard', [UserController::class, 'dashboard'])
        ->name('user.dashboard');
});
