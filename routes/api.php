<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\RoleController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\PresensiController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {

    // AUTH USER
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('checkRole:admin')->prefix('admin')->group(function () {

        Route::prefix('roles')->group(function () {

            Route::get('/', [RoleController::class, 'index']);
            Route::post('/create', [RoleController::class, 'store']);
            Route::put('/update', [RoleController::class, 'update']);
            Route::delete('/delete', [RoleController::class, 'destroy']);

        });

        Route::prefix('users')->group(function () {

            Route::get('/', [UserController::class, 'index']);
            Route::get('/show', [UserController::class, 'show']);
            Route::put('/update', [UserController::class, 'update']);
            Route::delete('/delete', [UserController::class, 'destroy']);

        });
        Route::prefix('presensi')->group(function () {

            Route::get('/', [PresensiController::class, 'index']);
            Route::get('/{id}', [PresensiController::class, 'show']);
            Route::delete('/delete/{id}', [PresensiController::class, 'destroy']);
        });
    });

    Route::middleware('checkRole:user')->prefix('presensi')->group(function () {

        Route::post('/checkin', [PresensiController::class, 'checkin']);
        Route::post('/checkout', [PresensiController::class, 'checkout']);
        Route::get('/history', [PresensiController::class, 'history']);

    });

});