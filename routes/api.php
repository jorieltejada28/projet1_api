<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/info', function () {
    return response()->json([
        'name'      => config('portfolio1'),
        'version'   => '1.0.0',
        'status'    => 'running',
        'timestamp' => now(),
    ]);
});

Route::prefix('auth')->group(function () {
    Route::post('/google', [GoogleAuthController::class, 'googleLogin']);
});
