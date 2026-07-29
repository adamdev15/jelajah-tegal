<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard', ['role' => 'konsumen']);
})->name('dashboard');
