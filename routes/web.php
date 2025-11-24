<?php

use App\Http\Controllers\PubblicController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PubblicController::class, 'home'])->name('home');

Route::get('/chi-siamo', [PubblicController::class, 'aboutUs'])->name('chi-siamo');

Route::get('/service', [ServiceController::class, 'service'])->name('servizi');
Route::get('/service/{id}',[ServiceController::class, 'detail'])->name('detail');
