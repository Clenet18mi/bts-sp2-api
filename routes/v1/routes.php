<?php

use App\Http\Controllers\API\v1\AuthController;
use App\Http\Controllers\API\v1\GenreController;
use App\Http\Controllers\API\v1\PlaylistController;
use App\Http\Controllers\API\v1\URLDecodeController;
use App\Http\Controllers\API\v1\VinylController;
use App\Http\Controllers\API\v1\UserController;
use App\Http\Controllers\API\v1\LoanController;

use App\Http\Controllers\API\v1\VinylCopyController;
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
        Route::prefix('vinyls')->group(function () {
            Route::get('/', [VinylController::class, 'index'])->name('vinyls.index');
            Route::get('/popular', [VinylController::class, 'popular'])->name('vinyls.popular');
            Route::get('/recommended', [VinylController::class, 'getRecommended']);
            Route::get('/{id}', [VinylController::class, 'show'])->name('vinyls.show');
            Route::get('/{vinyl}/edit', [VinylController::class, 'edit'])->name('vinyls.edit');
            Route::put('/{vinyl}', [VinylController::class, 'update'])->name('vinyls.update');
            Route::post('/store', [VinylController::class, 'store'])->name('vinyls.store');
            Route::patch('/{vinyl}', [VinylController::class, 'update'])->name('vinyls.patch');
            Route::delete('/{vinyl}', [VinylController::class, 'destroy'])->name('vinyls.destroy');
        });

        Route::prefix('vinyls-copies')->group(function () {
            Route::get('/available', [VinylCopyController::class, 'available'])->name('vinyls.available');
        });


        //Playlists
        Route::prefix('playlists')->group(function () {
            Route::get('/', [PlaylistController::class, 'index'])->name('playlists.index');
        });

        // Genres
        Route::prefix('genres')->group(function () {
            Route::get('/', [GenreController::class, 'index'])->name('genre.index');
        });

        // Loans
        Route::prefix('loans')->group(function () {
            Route::get('/',[LoanController::class , 'index'])->name('loans.index');
            Route::get('/active',[LoanController::class , 'active'])->name('loans.active');
            Route::get('/{id}',[LoanController::class , 'show'])->name('loans.show');
            Route::post('/return',[LoanController::class , 'return'])->name('loans.return');
            Route::post('/store',[LoanController::class , 'store'])->name('loans.store');
        });

        // Users
        Route::get('user', [App\Http\Controllers\API\v1\UserController::class, 'index']);
        Route::prefix('users')->group(function () {
            Route::get('/{id}/loans',[UserController::class , 'loans'])->name('user.loans');
            Route::get('/all', [App\Http\Controllers\API\v1\UserController::class, 'all']);
            Route::get('/all/active', [App\Http\Controllers\API\v1\UserController::class, 'allActive']);
            Route::post('/store', [UserController::class, 'store']);
        });
    });
});

Route::fallback(function (Request $request) {
    // If no routes is found, try to decode URL.
    return app(URLDecodeController::class)->handleDecodedRequest($request);
});
