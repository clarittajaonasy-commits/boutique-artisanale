@extends('layouts.app')
@section('titre', 'Mes Commandes')
@section('contenu')

<h2 class="page-title">Mon Espace</h2>
<p class="page-sub">Bienvenue {{ Auth::user()->name }}</p>

{{-- Actions rapides --}}
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <a href="{{ route('produits.index') }}" class="text-decoration-none">
            <div class="card p-4 text-center h-100"
                 style="border:1px solid #e8e0d0;transition:0.2s"
                 onmouseover="this.style.borderColor='var(--or)'"
                 onmouseout="this.style.borderColor='#e8e0d0'">
                <div style="font-size:2.5rem;margin-bottom:12px">🏺</div>
                <p class="page-title" style="font-size:1rem;margin:0">Voir les produits</p>
                <p style="color:#999;font-size:0.75rem;margin-top:6px;letter-spacing:0.1em">
                    Découvrir notre collection
                </p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('panier.index') }}" class="text-decoration-none">
            <div class="card p-4 text-center h-100"
                 style="border:1px solid #e8e0d0;transition:0.2s"
                 onmouseover="this.style.borderColor='var(--or)'"
                 onmouseout="this.style.borderColor='#e8e0d0'">
                <div style="font-size:2.5rem;margin-bottom:12px">🛒</div>
                <p class="page-title" style="font-size:1rem;margin:0">Mon Panier</p>
                <p style="color:#999;font-size:0.75rem;margin-top:6px;letter-spacing:0.1em">
                    Voir mes articles
                </p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('paiement.formulaire') }}" class="text-decoration-none">
            <div class="card p-4 text-center h-100"
                 style="border:1px solid #e8e0d0;transition:0.2s"
                 onmouseover="this.style.borderColor='var(--or)'"
                 onmouseout="this.style.borderColor='#e8e0d0'">
                <div style="font-size:2.5rem;margin-bottom:12px">💳</div>
                <p class="page-title" style="font-size:1rem;margin:0">Commander</p>
                <p style="color:#999;font-size:0.75rem;margin-top:6px;letter-spacing:0.1em">
                    Finaliser un achat
                </p>
            </div>
        </a>
    </div>
</div>

{{-- Mes commandes --}}
<h3 class="page-title" style="font-size:1.4rem;margin-bottom:4px">Mes Commandes</h3>
<p class="page-sub">Historique de vos achats</p>

<div class="card">
    <div class="card-header">
        <i class="bi bi-clock-history me-2"></i>Historique
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Détail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $commande)
                @php
                    $badges = [
                        'en_attente' => 'badge-attente',
                        'payee'      => 'badge-payee',
                        'expediee'   => 'badge-expediee',
                        'livree'     => 'badge-livree',
                        'annulee'    => 'badge-annulee',
                    ];
                @endphp
                <tr>
                    <td><strong>{{ $commande->numero }}</strong></td>
                    <td style="color:var(--or);font-family:'Playfair Display',serif;font-size:1rem">
                        {{ number_format($commande->total, 0, ',', ' ') }} Ar
                    </td>
                    <td>
                        <span class="{{ $badges[$commande->statut] ?? '' }}">
                            {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                        </span>
                    </td>
                    <td style="color:#999;font-size:0.82rem">
                        {{ $commande->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <a href="{{ route('commandes.show', $commande) }}"
                           class="btn-outline-or" style="text-decoration:none;padding:6px 14px">
                            <i class="bi bi-eye"></i> Voir
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div style="font-size:3rem;opacity:0.3;margin-bottom:12px">📦</div>
                        <p style="color:#999;letter-spacing:0.1em;font-size:0.82rem">
                            Vous n'avez pas encore de commande
                        </p>
                        <a href="{{ route('produits.index') }}" class="btn-or"
                           style="text-decoration:none;padding:10px 24px;margin-top:8px;display:inline-block">
                            Découvrir nos produits
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $commandes->links() }}</div>

@endsection
