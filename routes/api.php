<?php

use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/captcha/new', [CaptchaController::class, 'new'])->name('captcha.new');

Route::middleware('throttle:3,10')->group(function () {
    Route::post('/enroll', [EnrollmentController::class, 'store'])->name('enroll');
    Route::post('/register', [RegistrationController::class, 'store'])->name('register');
});
