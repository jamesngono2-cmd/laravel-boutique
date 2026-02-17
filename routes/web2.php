<?php

use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('vitrine.index');
})->name('vitrine.index');

Route::get('/index', function () {
    return view('dashboard.index');
})->name('dashboard.index');

Route::get('/produit', function () {
    return view('produits.index');
})->name('produit.index');

Route::middleware('guest')->group(function () {
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
});
Route::get('/contact', function () {
    return view('vitrine.contact');
})->name('vitrine.contact');

Route::get('/contact', [ContactController::class, 'create'])->name('vitrine.contact')->middleware('auth');
Route::post('/contact/{type}', [ContactController::class, 'store'])
    ->where('type', 'customer|shop')
    ->name('vitrine.contact.submit');
Route::get('/contact', [ContactController::class, 'create'])->name('vitrine.contact')->middleware('auth');
Route::post('/contact/{type}', [ContactController::class, 'store'])
    ->where('type', 'shop|customer')
    ->name('vitrine.contact.submit');
Route::resource('produits', ProduitController::class);

// Routes auth (Laravel Breeze / Jetstream / Fortify)
require __DIR__ . '/auth.php';
