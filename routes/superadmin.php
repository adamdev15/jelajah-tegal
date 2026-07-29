<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard', ['role' => 'superadmin']);
})->name('dashboard');
