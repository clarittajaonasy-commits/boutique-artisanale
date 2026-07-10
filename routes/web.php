<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AdminClientController;

/*
|--------------------------------------------------------------------------
| Login Admin (séparé — pas de middleware)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/
Route::get('/', [ProduitController::class, 'index'])->name('accueil');
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
Route::get('/produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');
Route::get('/produits/categorie/{categorie}', [ProduitController::class, 'parCategorie'])->name('produits.categorie');

/*
|--------------------------------------------------------------------------
| Authentification Client
|--------------------------------------------------------------------------
*/
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panier
|--------------------------------------------------------------------------
*/
Route::prefix('panier')->name('panier.')->group(function () {
    Route::get('/', [PanierController::class, 'index'])->name('index');
    Route::post('/ajouter/{produit}', [PanierController::class, 'ajouter'])->name('ajouter');
    Route::put('/modifier/{item}', [PanierController::class, 'modifier'])->name('modifier');
    Route::delete('/supprimer/{item}', [PanierController::class, 'supprimer'])->name('supprimer');
    Route::delete('/vider', [PanierController::class, 'vider'])->name('vider');
});

/*
|--------------------------------------------------------------------------
| Commandes & Paiement (client connecté)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::prefix('commandes')->name('commandes.')->group(function () {
        Route::get('/', [CommandeController::class, 'index'])->name('index');
        Route::get('/{commande}', [CommandeController::class, 'show'])->name('show');
        Route::get('/{commande}/confirmation', [CommandeController::class, 'confirmation'])->name('confirmation');
    });

    Route::prefix('paiement')->name('paiement.')->group(function () {
        Route::get('/', [PaiementController::class, 'formulaire'])->name('formulaire');
        Route::post('/valider', [PaiementController::class, 'valider'])->name('valider');
        Route::get('/succes/{commande}', [PaiementController::class, 'succes'])->name('succes');
    });
});

/*
|--------------------------------------------------------------------------
| Administration (middleware admin uniquement)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/clients', [AdminClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/{user}', [AdminClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/{user}/edit', [AdminClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{user}', [AdminClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{user}', [AdminClientController::class, 'destroy'])->name('clients.destroy');
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/produits', [AdminController::class, 'index'])->name('index');
    Route::get('/produits/create', [AdminController::class, 'create'])->name('create');
    Route::post('/produits', [AdminController::class, 'store'])->name('store');
    Route::get('/produits/{produit}/edit', [AdminController::class, 'edit'])->name('edit');
    Route::put('/produits/{produit}', [AdminController::class, 'update'])->name('update');
    Route::delete('/produits/{produit}', [AdminController::class, 'destroy'])->name('destroy');
    Route::get('/commandes', [AdminController::class, 'commandes'])->name('commandes');
    Route::put('/commandes/{commande}/statut', [AdminController::class, 'updateStatut'])->name('commandes.statut');
});