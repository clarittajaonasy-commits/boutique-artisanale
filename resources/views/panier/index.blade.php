@extends('layouts.app')

@section('titre', 'Mon Panier')

@section('contenu')
<h2 class="mb-4 fw-bold" style="color:#8B2FC9">🛒 Mon Panier</h2>

@if($items->isEmpty())
    <div class="text-center py-5">
        <p class="fs-4 text-muted">Votre panier est vide</p>
        <a href="{{ route('produits.index') }}" class="btn btn-violet">
            Voir les produits
        </a>
    </div>
@else
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <table class="table align-middle">
                <thead style="background:#f3e8ff">
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>{{ $item->produit->nom }}</td>
                        <td>{{ number_format($item->prix_unitaire, 0, ',', ' ') }} Ar</td>
                        <td>
                            <form method="POST" action="{{ route('panier.modifier', $item) }}"
                                  class="d-flex gap-2">
                                @csrf @method('PUT')
                                <input type="number" name="quantite"
                                       value="{{ $item->quantite }}"
                                       min="1" class="form-control" style="width:80px">
                                <button class="btn btn-sm btn-outline-secondary">↻</button>
                            </form>
                        </td>
                        <td class="fw-bold">
                            {{ number_format($item->sousTotal(), 0, ',', ' ') }} Ar
                        </td>
                        <td>
                            <form method="POST" action="{{ route('panier.supprimer', $item) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end mt-3">
                <h4 class="fw-bold" style="color:#8B2FC9">
                    Total : {{ number_format($panier->total(), 0, ',', ' ') }} Ar
                </h4>
                <a href="{{ route('paiement.formulaire') }}" class="btn btn-violet btn-lg mt-2">
                    Passer au paiement →
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
