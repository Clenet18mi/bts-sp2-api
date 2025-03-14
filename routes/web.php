<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/docs');
});

if(config('app.env') == 'local') {
    Route::get('/developer', [App\Http\Controllers\DevController::class, 'index']);
    Route::post('/developer/migration', [App\Http\Controllers\DevController::class, 'runMigration'])->name('run.migration');
    Route::post('/developer/seeder', [App\Http\Controllers\DevController::class, 'runSeeder'])->name('run.seeder');
    Route::post('/developer/cache', [App\Http\Controllers\DevController::class, 'clearCache'])->name('clear.cache');
}
