<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Illuminate\Http\Request $request) {
    $user = $request->user();
    
    // Check if superadmin
    $admin = \App\Models\AdminUser::where('auth_id', $user->id)->first();
    if ($admin && $admin->role === 'superadmin' && $admin->is_active) {
        return redirect()->route('superadmin.dashboard');
    }
    
    // Check if admin
    if ($admin && in_array($admin->role, ['admin', 'superadmin']) && $admin->is_active) {
        return redirect()->route('admin.dashboard');
    }
    
    // Check if mitra
    $mitra = \App\Models\MitraUser::where('user_id', $user->id)->first();
    if ($mitra) {
        return redirect()->route('mitra.dashboard');
    }
    
    // Default to konsumen
    return redirect()->route('konsumen.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
