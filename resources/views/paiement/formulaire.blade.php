@extends('layouts.app')

@section('titre', 'Paiement Sécurisé')

@section('contenu')
<h2 class="mb-4 fw-bold" style="color:#8B2FC9">🔒 Paiement Sécurisé</h2>

<div class="row">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm p-4">
            <form method="POST" action="{{ route('paiement.valider') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Adresse de livraison</label>
                    <textarea name="adresse_livraison" class="form-control"
                              rows="3" required
                              placeholder="Votre adresse complète..."></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Méthode de paiement</label>
                    <select name="methode" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <option value="mvola">📱 MVola</option>
                        <option value="orange_money">🟠 Orange Money</option>
                        <option value="virement">🏦 Virement bancaire</option>
                        <option value="especes">💵 Espèces à la livraison</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-violet btn-lg w-100">
                    ✅ Valider la commande
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4" style="background:#f3e8ff">
            <h5 class="fw-bold mb-3">Récapitulatif</h5>
            @foreach($panier->items as $item)
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ $item->produit->nom }} x{{ $item->quantite }}</span>
                    <span>{{ number_format($item->sousTotal(), 0, ',', ' ') }} Ar</span>
                </div>
            @endforeach
            <hr>
            <div class="d-flex justify-content-between fw-bold fs-5">
                <span>Total</span>
                <span style="color:#8B2FC9">
                    {{ number_format($panier->total(), 0, ',', ' ') }} Ar
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
