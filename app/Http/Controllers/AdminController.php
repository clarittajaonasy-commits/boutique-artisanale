<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /*
    |------------------------------------------
    | AUTH ADMIN
    |------------------------------------------
    */
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Accès réservé aux administrateurs.',
                ]);
            }
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')
                             ->with('success', 'Bienvenue Administrateur !');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')
                         ->with('success', 'Déconnecté avec succès.');
    }

    /*
    |------------------------------------------
    | DASHBOARD
    |------------------------------------------
    */
    public function dashboard()
    {
        $totalProduits     = Produit::count();
        $totalCommandes    = Commande::count();
        $commandesRecentes = Commande::with('user')->latest()->limit(5)->get();
        $chiffreAffaires   = Commande::where('statut', '!=', 'annulee')->sum('total');
        $commandesLivrees  = Commande::where('statut', 'livree')->count();

        return view('admin.dashboard', compact(
            'totalProduits',
            'totalCommandes',
            'commandesRecentes',
            'chiffreAffaires',
            'commandesLivrees'
        ));
    }

    /*
    |------------------------------------------
    | PRODUITS
    |------------------------------------------
    */
    public function index()
    {
        $produits = Produit::with('categorie')->latest()->get();
        return view('admin.produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('admin.produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|string|max:255',
            'description'  => 'required|string',
            'prix'         => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug']          = Str::slug($request->nom);
        $data['est_disponible'] = $request->has('est_disponible');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        Produit::create($data);

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Produit ajouté avec succès !');
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::all();
        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $request->validate([
            'nom'          => 'required|string|max:255',
            'description'  => 'required|string',
            'prix'         => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug']          = Str::slug($request->nom);
        $data['est_disponible'] = $request->has('est_disponible');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Produit modifié avec succès !');
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('admin.dashboard')
                         ->with('success', 'Produit supprimé !');
    }

    /*
    |------------------------------------------
    | COMMANDES
    |------------------------------------------
    */
    public function commandes()
    {
        $commandes = Commande::with('user', 'items.produit')
                        ->latest()
                        ->paginate(10);

        return view('admin.commandes', compact('commandes'));
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,payee,expediee,livree,annulee',
        ]);

        $commande->update(['statut' => $request->statut]);

        return redirect()->route('admin.commandes')
                         ->with('success', 'Statut mis à jour !');
    }
}