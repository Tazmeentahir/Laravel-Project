<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::post('/signup', [App\Http\Controllers\API\AuthController::class, 'signup']);