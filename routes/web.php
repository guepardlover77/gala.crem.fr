<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EditionController;
use App\Http\Controllers\Admin\ExportController;

use App\Http\Controllers\Admin\RegistrantController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\PublicController;

use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [PublicController::class, 'welcome'])->name('public.welcome');
Route::post('/identifier', [PublicController::class, 'identify'])->name('public.identify');
Route::get('/tables', [PublicController::class, 'tables'])->name('public.tables');
Route::post('/choisir-table', [PublicController::class, 'chooseTable'])->name('public.choose-table');
Route::get('/confirmation', [PublicController::class, 'confirmation'])->name('public.confirmation');

// Navettes
Route::get('/navettes', [PublicController::class, 'navettes'])->name('public.navettes');
Route::post('/choisir-navettes', [PublicController::class, 'chooseNavettes'])->name('public.choose-navettes');
Route::get('/confirmation-navettes', [PublicController::class, 'confirmationNavettes'])->name('public.confirmation-navettes');

// Auth Google
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');

// DEV ONLY : connexion rapide sans Google OAuth (a supprimer en production)
if (app()->environment('local')) {
    Route::get('/dev-login', function () {
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'admin@dev.local'],
            ['name' => 'Admin Dev', 'google_id' => 'dev']
        );
        auth()->login($user);
        return redirect()->route('admin.dashboard');
    });
}

// Admin
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('registrants', RegistrantController::class)->except(['show']);

    Route::get('/tables', [TableController::class, 'index'])->name('tables.index');
    Route::post('/tables/remove/{registrant}', [TableController::class, 'removeRegistrant'])->name('tables.remove');
    Route::post('/tables/move/{registrant}', [TableController::class, 'moveRegistrant'])->name('tables.move');

    Route::get('/edition', [EditionController::class, 'edit'])->name('edition.edit');
    Route::put('/edition', [EditionController::class, 'update'])->name('edition.update');
    Route::post('/edition/categories', [EditionController::class, 'storeCategory'])->name('categories.store');
    Route::put('/edition/categories/{category}', [EditionController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/edition/categories/{category}', [EditionController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/exports/inscrits', [ExportController::class, 'registrants'])->name('exports.registrants');
    Route::get('/exports/plan-de-salle', [ExportController::class, 'seating'])->name('exports.seating');
    Route::get('/exports/regimes', [ExportController::class, 'dietary'])->name('exports.dietary');
});

// Inscription (vente au local)
Route::prefix('inscription')->middleware(['auth', 'vente'])->name('inscription.')->group(function () {
    Route::get('/', [InscriptionController::class, 'index'])->name('index');
    Route::get('/nouveau', [InscriptionController::class, 'create'])->name('create');
    Route::post('/', [InscriptionController::class, 'store'])->name('store');
    Route::get('/{registrant}', [InscriptionController::class, 'show'])->name('show');
    Route::get('/{registrant}/modifier', [InscriptionController::class, 'edit'])->name('edit');
    Route::put('/{registrant}', [InscriptionController::class, 'update'])->name('update');
    Route::delete('/{registrant}', [InscriptionController::class, 'destroy'])->name('destroy');
});

