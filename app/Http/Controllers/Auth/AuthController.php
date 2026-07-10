<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Afficher formulaire connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Traiter la connexion
public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    // Sauvegarder session_id AVANT connexion
    $sessionId = session()->getId();

    if (Auth::attempt($request->only('email', 'password'))) {

        // Admin → dashboard admin
        if (Auth::user()->role === 'admin') {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')
                             ->with('success', 'Bienvenue Admin !');
        }

        // Récupérer panier anonyme AVANT regenerate
        $panierAnonyme = \App\Models\Panier::where('session_id', $sessionId)
                            ->with('items')
                            ->first();

        $request->session()->regenerate();

        // Fusionner panier anonyme avec panier client
        if ($panierAnonyme && $panierAnonyme->items->count() > 0) {
            $panierClient = \App\Models\Panier::firstOrCreate(
                ['user_id' => Auth::id()]
            );

            foreach ($panierAnonyme->items as $item) {
                $existant = \App\Models\PanierItem::where('panier_id', $panierClient->id)
                                ->where('produit_id', $item->produit_id)
                                ->first();

                if ($existant) {
                    $existant->increment('quantite', $item->quantite);
                } else {
                    \App\Models\PanierItem::create([
                        'panier_id'     => $panierClient->id,
                        'produit_id'    => $item->produit_id,
                        'quantite'      => $item->quantite,
                        'prix_unitaire' => $item->prix_unitaire,
                    ]);
                }
            }

            $panierAnonyme->items()->delete();
            $panierAnonyme->delete();

            // ✅ Panier non vide → aller au panier
            return redirect()->route('panier.index')
                             ->with('success', 'Bienvenue ' . Auth::user()->name . ' ! Votre panier est prêt.');
        }

        // ✅ Panier vide → aller à l'accueil
        return redirect()->route('accueil')
                         ->with('success', 'Bienvenue ' . Auth::user()->name . ' !');
    }

    return back()->withErrors([
        'email' => 'Email ou mot de passe incorrect.',
    ]);
}

    // Afficher formulaire inscription
    public function showRegister()
    {
        return view('auth.register');
    }

    // Traiter l'inscription
   public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // ✅ Après inscription → page login
    return redirect()->route('login')
                     ->with('success', 'Compte créé ! Connectez-vous maintenant.');
}
    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil')
                         ->with('success', 'Vous êtes déconnecté.');
    }
}