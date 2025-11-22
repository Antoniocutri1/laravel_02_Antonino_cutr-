<?php

use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/chi-siamo', function () {
    return view('chi_siamo');
})->name('chi-siamo');

Route::get('/service', [ServiceController::class, 'service'])->name('servizi');
Route::get('/service/{id}',[ServiceController::class, 'detail'])->name('detail');
