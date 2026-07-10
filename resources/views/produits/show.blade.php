@extends('layouts.app')
@section('titre', $produit->nom)
@section('contenu')

<div style="padding: 0 20px">

{{-- Breadcrumb --}}
<nav class="mb-4">
    <a href="{{ route('produits.index') }}"
       style="color:#999;text-decoration:none;font-size:0.78rem;letter-spacing:0.12em;text-transform:uppercase">
        <i class="bi bi-arrow-left me-2"></i>Retour aux produits
    </a>
</nav>

<div class="row g-4">
    {{-- Image --}}
    <div class="col-md-5">
        <div style="border:1px solid #e8e0d0;overflow:hidden;background:#f5f0e8">
            @if($produit->image)
                <img src="{{ asset('storage/'.$produit->image) }}"
                     alt="{{ $produit->nom }}"
                     style="width:100%;height:420px;object-fit:contain;
                            background:#f5f0e8;display:block">
            @else
                <div style="height:420px;background:#f0e8d8;display:flex;
                            align-items:center;justify-content:center;font-size:6rem">
                    🏺
                </div>
            @endif
        </div>
    </div>

    {{-- Infos produit --}}
    <div class="col-md-7">
        <div style="background:#fff;border:1px solid #e8e0d0;padding:32px">
            <span class="badge-or mb-3 d-inline-block">
                {{ $produit->categorie->nom ?? 'Artisanat' }}
            </span>

            <h2 style="font-family:'Playfair Display',serif;font-size:1.8rem;
                       color:var(--noir);letter-spacing:0.04em;margin-bottom:12px">
                {{ $produit->nom }}
            </h2>

            <p style="color:#888;font-size:0.88rem;line-height:1.8;margin-bottom:24px">
                {{ $produit->description }}
            </p>

            <div class="d-flex align-items-center gap-3 mb-4">
                <span style="font-family:'Playfair Display',serif;
                             font-size:2rem;color:var(--or)">
                    {{ number_format($produit->prix, 0, ',', ' ') }} Ar
                </span>
                @if($produit->stock > 0)
                    <span style="background:#e8f5e9;color:#1b5e20;border:1px solid #a5d6a7;
                                 font-size:0.72rem;padding:4px 12px;letter-spacing:0.1em">
                        En stock ({{ $produit->stock }})
                    </span>
                @else
                    <span style="background:#ffebee;color:#b71c1c;border:1px solid #ef9a9a;
                                 font-size:0.72rem;padding:4px 12px;letter-spacing:0.1em">
                        Rupture de stock
                    </span>
                @endif
            </div>

            @if($produit->stock > 0)
                <form method="POST" action="{{ route('panier.ajouter', $produit) }}">
                    @csrf
                    <div class="d-flex gap-3 align-items-center mb-4">
                        <label style="color:#666;font-size:0.72rem;letter-spacing:0.15em;
                                      text-transform:uppercase">Quantité</label>
                        <input type="number" name="quantite"
                               value="1" min="1" max="{{ $produit->stock }}"
                               class="form-control" style="width:90px">
                    </div>
                    <button class="btn-or w-100" style="padding:14px;font-size:0.78rem;
                                                        width:100%;display:block;text-align:center">
                        <i class="bi bi-cart-plus me-2"></i>Ajouter au panier
                    </button>
                </form>
            @else
                <button style="width:100%;padding:14px;background:#f5f5f5;
                               border:1px solid #ddd;color:#999;cursor:not-allowed;
                               font-size:0.78rem;letter-spacing:0.15em;text-transform:uppercase">
                    Produit indisponible
                </button>
            @endif
        </div>
    </div>
</div>

{{-- Produits similaires --}}
@if($produitsSimilaires->count() > 0)
<div class="mt-5">
    <h3 style="font-family:'Playfair Display',serif;font-size:1.4rem;
               color:var(--noir);margin-bottom:4px">
        Produits similaires
    </h3>
    <p style="color:#999;font-size:0.72rem;letter-spacing:0.2em;
              text-transform:uppercase;margin-bottom:24px">
        Vous aimerez aussi
    </p>
    <div class="row row-cols-2 row-cols-md-4 g-3">
    @foreach($produitsSimilaires as $similaire)
    <div class="col">
        <a href="{{ route('produits.show', $similaire) }}" class="text-decoration-none">
            <div style="background:#fff;border:1px solid #e8e0d0;
                        transition:0.3s;overflow:hidden"
                 onmouseover="this.style.borderColor='var(--or)';this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.borderColor='#e8e0d0';this.style.transform='translateY(0)'">
                @if($similaire->image)
                    <img src="{{ asset('storage/'.$similaire->image) }}"
                         alt="{{ $similaire->nom }}"
                         style="width:100%;height:160px;object-fit:contain;
                                background:#f5f0e8;display:block">
                @else
                    <div style="height:160px;background:#f0e8d8;display:flex;
                                align-items:center;justify-content:center;
                                font-size:2.5rem">🏺</div>
                @endif
                <div style="padding:12px">
                    <p style="font-family:'Playfair Display',serif;font-size:0.9rem;
                              color:var(--noir);margin-bottom:4px;font-weight:500">
                        {{ $similaire->nom }}
                    </p>
                    <p style="color:var(--or);font-family:'Playfair Display',serif;
                              font-size:1rem;margin:0">
                        {{ number_format($similaire->prix, 0, ',', ' ') }} Ar
                    </p>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>
</div>
@endif

@endsection