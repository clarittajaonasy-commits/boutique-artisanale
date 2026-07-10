<?php

namespace App\Http\Controllers;

use App\Models\Panier;
use App\Models\PanierItem;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanierController extends Controller
{
    // Récupère ou crée le panier
    private function getPanier()
    {
        if (Auth::check()) {
            return Panier::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = session()->getId();
        return Panier::firstOrCreate(['session_id' => $sessionId]);
    }

    // Afficher le panier
    public function index()
    {
        $panier = $this->getPanier();
        $items  = $panier->items()->with('produit')->get();

        return view('panier.index', compact('panier', 'items'));
    }

    // Ajouter un produit
   public function ajouter(Request $request, Produit $produit)
{
    $panier   = $this->getPanier();
    $quantite = $request->input('quantite', 1);

    $item = PanierItem::where('panier_id', $panier->id)
                ->where('produit_id', $produit->id)
                ->first();

    if ($item) {
        $item->increment('quantite', $quantite);
    } else {
        PanierItem::create([
            'panier_id'     => $panier->id,
            'produit_id'    => $produit->id,
            'quantite'      => $quantite,
            'prix_unitaire' => $produit->prix,
        ]);
    }

    // ✅ Si non connecté → rediriger vers login
    if (!Auth::check()) {
        return redirect()->route('login')
                         ->with('success', 'Produit ajouté ! Connectez-vous pour finaliser.');
    }

    return redirect()->route('panier.index')
                     ->with('success', 'Produit ajouté au panier !');
}

    // Modifier la quantité
    public function modifier(Request $request, PanierItem $item)
    {
        $request->validate(['quantite' => 'required|integer|min:1']);
        $item->update(['quantite' => $request->quantite]);

        return redirect()->route('panier.index')
                         ->with('success', 'Panier mis à jour !');
    }

    // Supprimer un item
    public function supprimer(PanierItem $item)
    {
        $item->delete();

        return redirect()->route('panier.index')
                         ->with('success', 'Produit supprimé du panier !');
    }

    // Vider le panier
    public function vider()
    {
        $panier = $this->getPanier();
        $panier->items()->delete();

        return redirect()->route('panier.index')
                         ->with('success', 'Panier vidé !');
    }
}