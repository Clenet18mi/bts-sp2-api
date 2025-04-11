<?php

use App\Http\Controllers\API\v1\AuthController;
use App\Http\Controllers\API\v1\GenreController;
use App\Http\Controllers\API\v1\PlaylistController;
use App\Http\Controllers\API\v1\URLDecodeController;
use App\Http\Controllers\API\v1\VinylController;
use App\Http\Controllers\API\v1\UserController;
use App\Http\Controllers\API\v1\LoanController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->namespace('App\Http\Controllers\API\v1')->group(function () {
    // Public routes
    Route::controller(AuthController::class)->group(function () {
        Route::post('register', 'register');
        Route::post('login', 'login');
    });

    // Private routes
    Route::middleware('auth:sanctum')->group(function () {

        // Vinyls
        Route::get('vinyls', [VinylController::class, 'index'])->name('vinyls.index');
        Route::get('vinyls/recommended', [VinylController::class, 'getRecommended']);
        Route::get('vinyls/available', [VinylController::class, 'available'])->name('vinyls.edit');
        Route::get('vinyls/{id}', [VinylController::class, 'show'])->name('vinyls.show');
        Route::get('vinyls/{vinyl}/edit', [VinylController::class, 'edit'])->name('vinyls.edit');
        Route::put('vinyls/{vinyl}', [VinylController::class, 'update'])->name('vinyls.update');
        Route::post('vinyls/store', [VinylController::class, 'store'])->name('vinyls.store');
        Route::patch('vinyls/{vinyl}', [VinylController::class, 'update'])->name('vinyls.patch');
        Route::delete('vinyls/{vinyl}', [VinylController::class, 'destroy'])->name('vinyls.destroy');

        //Playlists
        Route::get('playlists', [PlaylistController::class, 'index'])->name('playlists.index');

        // Genres
        Route::get('genres', [GenreController::class, 'index'])->name('genre.index');

        // Loans
        Route::get('loans',[LoanController::class , 'index'])->name('loans');
        Route::get('loans/active',[LoanController::class , 'active'])->name('loans');
        Route::get('loans/{id}',[LoanController::class , 'show'])->name('loans');
        Route::post('loans/return',[LoanController::class , 'return'])->name('loans');
        Route::post('loans/store',[LoanController::class , 'store'])->name('loans');

        // Users
        Route::get('users/{id}/loans',[UserController::class , 'loans'])->name('user.loans');
        Route::get('user', [App\Http\Controllers\API\v1\UserController::class, 'index']);
        Route::get('users/all', [App\Http\Controllers\API\v1\UserController::class, 'all']);
        Route::post('users/store', [UserController::class, 'store']);
    });
});

Route::fallback(function (Request $request) {
    // If no routes is found, try to decode URL.
    return app(URLDecodeController::class)->handleDecodedRequest($request);
});
