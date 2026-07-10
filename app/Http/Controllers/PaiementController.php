<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\CommandeItem;
use App\Models\Panier;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaiementController extends Controller
{
    // Formulaire de paiement
    public function formulaire()
    {
        $panier = Panier::where('user_id', Auth::id())
                    ->with('items.produit')
                    ->first();

        if (!$panier || $panier->items->isEmpty()) {
            return redirect()->route('panier.index')
                             ->with('error', 'Votre panier est vide !');
        }

        return view('paiement.formulaire', compact('panier'));
    }

    // Valider et créer la commande
    public function valider(Request $request)
    {
        $request->validate([
            'methode'          => 'required|in:mvola,orange_money,virement,especes',
            'adresse_livraison'=> 'required|string|max:500',
        ]);

        $panier = Panier::where('user_id', Auth::id())
                    ->with('items.produit')
                    ->first();

        if (!$panier || $panier->items->isEmpty()) {
            return redirect()->route('panier.index')
                             ->with('error', 'Votre panier est vide !');
        }

        DB::transaction(function () use ($request, $panier) {
            // Créer la commande
            $commande = Commande::create([
                'user_id'           => Auth::id(),
               'numero' => 'CMD-' . (Commande::count() + 1),
                'total'             => $panier->total(),
                'statut'            => 'en_attente',
                'adresse_livraison' => $request->adresse_livraison,
            ]);

            // Créer les items de commande
            foreach ($panier->items as $item) {
                CommandeItem::create([
                    'commande_id'   => $commande->id,
                    'produit_id'    => $item->produit_id,
                    'quantite'      => $item->quantite,
                    'prix_unitaire' => $item->prix_unitaire,
                ]);

                // Décrémenter le stock
                $item->produit->decrement('stock', $item->quantite);
            }

            // Créer le paiement
            Paiement::create([
                'commande_id' => $commande->id,
                'montant'     => $commande->total,
                'methode'     => $request->methode,
                'statut'      => 'en_attente',
                'reference'   => 'PAY-' . strtoupper(Str::random(10)),
            ]);

            // Vider le panier
            $panier->items()->delete();

            session(['derniere_commande_id' => $commande->id]);
        });

        $commandeId = session('derniere_commande_id');
        return redirect()->route('paiement.succes', $commandeId);
    }

    // Page de succès
    public function succes(Commande $commande)
    {
        $commande->load('items.produit', 'paiement');
        return view('paiement.succes', compact('commande'));
    }
}