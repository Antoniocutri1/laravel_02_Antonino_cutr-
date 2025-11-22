<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/pagina1', function () {
    return view('chi_siamo');
})->name('chi-siamo');

Route::get('/pagina2', function () {
    return view('servizi.servizi');
})->name('servizi');
