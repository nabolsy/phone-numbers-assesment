<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhoneNumberController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [PhoneNumberController::class, 'index'])->name('phone-numbers.index');
