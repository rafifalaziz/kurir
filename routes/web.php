<?php

use App\Http\Controllers\KurirController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResource('kurirs', KurirController::class);