<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/docs');
});

if(config('app.env') == 'local') {
    Route::get('/administration', [\App\Http\Controllers\DevController::class, 'index']);
}
