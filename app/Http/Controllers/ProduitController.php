<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    // Page d'accueil & liste des produits
   public function index()
{
    // 1 produit par catégorie pour l'accueil
    $categories = \App\Models\Categorie::with(['produits' => function($q) {
        $q->where('est_disponible', true)->limit(1);
    }])->get();

    $produits = collect();
    foreach ($categories as $cat) {
        if ($cat->produits->count() > 0) {
            $produits->push($cat->produits->first());
        }
    }

    return view('produits.index', compact('produits', 'categories'));
}

    // Détail d'un produit
    public function show(Produit $produit)
{
    $produitsSimilaires = Produit::where('categorie_id', $produit->categorie_id)
                            ->where('id', '!=', $produit->id)
                            ->where('est_disponible', true)
                            ->limit(4)
                            ->get();

    // Si pas de similaires dans la même catégorie, prendre d'autres produits
    if ($produitsSimilaires->isEmpty()) {
        $produitsSimilaires = Produit::where('id', '!=', $produit->id)
                                ->where('est_disponible', true)
                                ->limit(4)
                                ->get();
    }

    return view('produits.show', compact('produit', 'produitsSimilaires'));
}

    // Produits par catégorie
    public function parCategorie(Categorie $categorie)
    {
        $produits = Produit::where('categorie_id', $categorie->id)
                    ->where('est_disponible', true)
                    ->paginate(9);

        return view('produits.index', compact('produits', 'categorie'));
    }
}