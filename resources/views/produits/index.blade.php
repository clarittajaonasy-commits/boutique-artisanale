@extends('layouts.app')
@section('titre', 'Nos Produits Artisanaux')
@section('contenu')

<div style="padding:30px 40px 20px 40px">
    <h2 class="page-title">Produits Artisanaux</h2>
    <p class="page-sub">{{ $produits->count() }} produits disponibles</p>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);width:100%">
    @forelse($produits as $produit)
        <div style="border:1px solid #e8e0d0;background:#fff;
                    display:flex;flex-direction:column;transition:0.3s"
             onmouseover="this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'"
             onmouseout="this.style.boxShadow='none'">

            <div style="overflow:hidden;display:block;flex-shrink:0">
                @if($produit->image)
                    <img src="{{ asset('storage/'.$produit->image) }}"
                         alt="{{ $produit->nom }}"
                         style="width:100%;height:380px;object-fit:cover;display:block;transition:0.4s;cursor:default"
                         onmouseover="this.style.transform='scale(1.04)'"
                         onmouseout="this.style.transform='scale(1)'">
                @else
                    <div style="height:280px;background:#f0e8d8;display:flex;
                                align-items:center;justify-content:center;font-size:3.5rem">🏺</div>
                @endif
            </div>

            <div style="padding:16px;display:flex;flex-direction:column;flex-grow:1">
                <span style="display:block;background:var(--noir);color:var(--or);
                             font-size:0.6rem;letter-spacing:0.18em;text-transform:uppercase;
                             padding:5px 10px;margin-bottom:10px;width:fit-content">
                    {{ $produit->categorie->nom ?? 'Artisanat' }}
                </span>

                <a href="{{ route('produits.show', $produit) }}"
                   class="text-decoration-none">
                    <h6 style="font-family:'Playfair Display',serif;font-size:1.05rem;
                               color:var(--noir);margin-bottom:6px">
                        {{ $produit->nom }}
                    </h6>
                </a>

                <p style="color:#666;font-size:0.9rem;line-height:1.6;
                          margin-bottom:20px;flex-grow:1">
                    {{ Str::limit($produit->description, 100) }}
                </p>

                <div style="display:flex;align-items:center;justify-content:space-between;
                            border-top:1px solid #f0e8d8;padding-top:16px;margin-top:auto">
                    <div>
                        <span style="font-family:'Playfair Display',serif;
                                     font-size:1.4rem;color:var(--or);font-weight:700">
                            {{ number_format($produit->prix, 0, ',', ' ') }} Ar
                        </span>
                    </div>
                    <form method="POST" action="{{ route('panier.ajouter', $produit) }}">
                        @csrf
                        <button style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;border:none;padding:10px 18px;border-radius:10px;font-weight:600;font-size:0.8rem;cursor:pointer;transition:all 0.3s ease;box-shadow:0 4px 12px rgba(201,168,76,0.3)"
                                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(201,168,76,0.4)'"
                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 12px rgba(201,168,76,0.3)'">
                            <i class="bi bi-cart-plus" style="margin-right:4px"></i>
                            Ajouter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column:1/-1;text-align:center;padding:80px 40px">
            <div style="max-width:500px;margin:0 auto">
                <div style="font-size:4rem;margin-bottom:20px;color:#ddd">🏺</div>
                <h3 style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--noir);margin-bottom:12px">
                    Aucun produit disponible
                </h3>
                <p style="color:#666;font-size:1rem;letter-spacing:0.02em">
                    Revenez bientôt pour découvrir nos nouvelles créations artisanales
                </p>
            </div>
        </div>
    @endforelse
</div>

@endsection