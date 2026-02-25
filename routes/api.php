<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasswordController;
use App\Http\Middleware\ChangePasswordRateLimit;

Route::post('/change-password', [PasswordController::class, 'changePassword'])
    ->middleware(ChangePasswordRateLimit::class);
