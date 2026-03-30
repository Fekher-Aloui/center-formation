<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Front\FrontController;

// Imports des Dashboards (Controllers spécifiques par dossier)
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Formateur\FormateurController;
use App\Http\Controllers\Apprenant\ApprenantController;

// Imports des ressources API / CRUD
use App\Http\Controllers\UserController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\InscriptionController;

/*
|--------------------------------------------------------------------------
| Front Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontController::class, 'index'])->name('index');
Route::get('/about', [FrontController::class, 'about'])->name('about');
Route::get('/course', [FrontController::class, 'course'])->name('course');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::get('/team', [FrontController::class, 'team'])->name('team');
Route::get('/testimonial', [FrontController::class, 'testimonial'])->name('testimonial');

/*
|--------------------------------------------------------------------------
| Dashboard selon le rôle
|--------------------------------------------------------------------------
*/

// Admin
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->middleware(['auth', 'role:administrateur'])
    ->name('admin.dashboard');

// Formateur
Route::get('/formateur/dashboard', [FormateurController::class, 'dashboard'])
    ->middleware(['auth', 'role:formateur'])
    ->name('formateur.dashboard');

// Apprenant
Route::get('/apprenant/dashboard', [ApprenantController::class, 'dashboard'])
    ->middleware(['auth', 'role:apprenant'])
    ->name('apprenant.dashboard');

/*
|--------------------------------------------------------------------------
| Redirection après Login
|--------------------------------------------------------------------------
*/
Route::get('/redirect-role', function () {
    $user = auth()->user();
    
    // Vérification de sécurité si le rôle n'est pas chargé
    if (!$user->role) {
        return redirect()->route('index');
    }

    $role = $user->role->nom;

    if ($role === 'administrateur') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'formateur') {
        return redirect()->route('formateur.dashboard');
    }

    if ($role === 'apprenant') {
        return redirect()->route('apprenant.dashboard');
    }

    return redirect()->route('index');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| Profile (Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| API Routes (CRUD)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->middleware('auth')->group(function () {

    // Admin uniquement
    Route::apiResource('users', UserController::class)
        ->middleware('role:administrateur');

    // Admin + Formateur
    Route::apiResource('formations', FormationController::class)
        ->middleware('role:administrateur,formateur');

    Route::apiResource('sessions', SessionController::class)
        ->middleware('role:administrateur,formateur');

    // Apprenant + Admin
    Route::apiResource('inscriptions', InscriptionController::class)
        ->middleware('role:administrateur,apprenant');
});