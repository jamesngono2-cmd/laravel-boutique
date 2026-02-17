<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\BoutiqueController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', fn() => view('vitrine.index'))
    ->name('vitrine.index');

// Redirection simple pour /admin vers /admin/dashboard
Route::redirect('/admin', 'dashboard.index');

// Authentification et prof
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::get('/produits', function () {
    return view('produits.index');
})->name('produis.index');

Route::get('/produits', function () {
    return view('produits.create');
})->name('produis.create');

Route::get('/produits', function () {
    return view('produits.edit');
})->name('produis.edit');

Route::get('/produits', function () {
    return view('produits.show');
})->name('produis.show');

// Contact (auth requis pour accéder au formulaire)
Route::get('/contact', [ContactController::class, 'create'])->name('vitrine.contact')->middleware('auth');
Route::post('/contact/{type}', [ContactController::class, 'store'])
    ->where('type', 'customer|shop')
    ->name('vitrine.contact.submit');

// Mot de passe oublié (invité uniquement)
Route::middleware('guest')->group(function () {
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
});

// Redirection après connexion selon le rôle
Route::get('/redirect-after-login', function () {
    $user = Auth::user();

    if (!$user || !in_array($user->role, ['admin', 'vendor', 'client'])) {
        abort(403, 'Rôle utilisateur invalide.');
    }

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'vendor' => redirect()->route('vendor.dashboard'),
        'client' => redirect()->route('vitrine.index'),
    };
})->middleware('auth');

// Dashboard client (un seul point d'entrée)
Route::middleware(['auth',])->prefix('client')->name('client.')->group(function () {
    Route::view('/client', 'vitrine.index')->name('vitrine.index');
    Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
});

// Marketplace (utilisateurs connectés)


// Espace Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'dashboard.index')->name('dashboard');
    Route::resource('/produits', ProduitController::class)->names('produits');
});

// Espace Vendeur
Route::middleware(['auth',])->prefix('vendor')->name('vendor.')->group(function () {
    Route::view('/dashboard', 'vendor.dashboard')->name('dashboard');
    Route::resource('/produits', ProduitController::class)
        ->except(['destroy'])
        ->names('produits');
});

// Routes pour les catégories
Route::resource('categories', CategorieController::class)->middleware(['auth']);

// Routes pour les boutiques
Route::resource('boutiques', BoutiqueController::class)->middleware(['auth']);

Route::resource('produits', ProduitController::class)->middleware(['auth']);
// Routes auth (Laravel Breeze / Jetstream / Fortify)
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

Route::get('/boutiques/{boutique}/produits/create', [ProduitController::class, 'createFromBoutique'])
    ->name('boutiques.produits.create');
Route::post('/boutiques/{boutique}/produits', [ProduitController::class, 'storeFromBoutique'])
    ->name('boutiques.produits.store');


// Page de vitrine publique
Route::get('/', [App\Http\Controllers\VitrineController::class, 'index'])->name('vitrine.index');

// Détail d’un produit
Route::get('/vitrine/{id}', [App\Http\Controllers\VitrineController::class, 'show'])->name('vitrine.show');


require __DIR__ . '/auth.php';
