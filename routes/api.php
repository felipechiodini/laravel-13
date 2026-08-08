<?php

use Illuminate\Support\Facades\Route;

Route::post('/user', \App\Http\Controllers\CreateUserController::class);
