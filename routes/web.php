<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::resource('compras', PurchaseController::class)
        ->parameters(['compras' => 'purchase'])
        ->only(['index', 'store', 'edit', 'update', 'destroy']);
    Route::get('ventas', [SaleController::class, 'index'])->name('ventas.index');
    Route::post('ventas', [SaleController::class, 'store'])->name('ventas.store');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');



    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});
require __DIR__.'/auth.php';
 