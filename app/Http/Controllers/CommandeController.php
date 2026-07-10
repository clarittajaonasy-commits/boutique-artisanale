<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Panier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    // Liste des commandes de l'utilisateur
   public function index()
{
    // Rediriger admin vers son dashboard
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    $commandes = Commande::where('user_id', Auth::id())
                    ->latest()
                    ->paginate(10);

    return view('commandes.index', compact('commandes'));
}

    // Détail d'une commande
   public function show(Commande $commande)
{
    // Vérifier que la commande appartient à l'utilisateur connecté
    if ($commande->user_id !== Auth::id()) {
        abort(403, 'Accès non autorisé.');
    }

    $commande->load('items.produit', 'paiement');

    return view('commandes.show', compact('commande'));
}
}