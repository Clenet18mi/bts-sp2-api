<?php

use App\Http\Controllers\API\v1\AuthController;
use App\Http\Controllers\API\v1\URLDecodeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    // Public routes
    Route::controller(AuthController::class)->group(function () {
        Route::post('register', 'register');
        Route::post('login', 'login');
    });

    // Private routes
    Route::middleware('auth:sanctum')->group(function () {
    });
});

Route::fallback(function (Request $request) {
    // If no routes is found, try to decode URL.
    return app(URLDecodeController::class)->handleDecodedRequest($request);
});
