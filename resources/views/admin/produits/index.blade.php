@extends('admin.layout')
@section('titre', 'Gestion des Produits')
@section('contenu')

<div style="padding:30px 40px 20px 40px">
    <h2 style="font-family:'Playfair Display',serif;font-size:2.5rem;color:var(--text-color);font-weight:700;margin-bottom:8px">Gestion des Produits</h2>
    <p style="color:var(--text-muted);font-size:1.1rem;letter-spacing:0.02em;margin:0">{{ $produits->count() }} produits dans le catalogue</p>
</div>

<div style="width:100%;max-width:100%">
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:24px">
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
                <span style="display:block;background:#000;color:#ff9900;
                             font-size:0.6rem;letter-spacing:0.18em;text-transform:uppercase;
                             padding:5px 10px;margin-bottom:10px;width:fit-content">
                    {{ $produit->categorie->nom ?? 'Artisanat' }}
                </span>

                <h6 style="font-family:'Playfair Display',serif;font-size:1.05rem;
                           color:#000;margin-bottom:6px;cursor:default">
                    {{ $produit->nom }}
                </h6>

                <p style="color:#666;font-size:0.78rem;line-height:1.6;
                          margin-bottom:16px;flex-grow:1">
                    {{ Str::limit($produit->description, 80) }}
                </p>

                <div style="display:flex;align-items:center;justify-content:space-between;
                            border-top:1px solid #f0e8d8;padding-top:12px;margin-top:auto">
                    <span style="font-family:'Playfair Display',serif;
                                 font-size:1.15rem;color:#ff9900;font-weight:700">
                        {{ number_format($produit->prix, 0, ',', ' ') }} Ar
                    </span>
                    <span style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);color:#666;padding:6px 12px;border-radius:6px;font-size:0.75rem;font-weight:500">
                        ID: {{ $produit->id }}
                    </span>
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column:span 3;text-align:center;padding:60px 0">
            <p style="color:#999;letter-spacing:0.1em;font-size:0.82rem">
                Aucun produit disponible
            </p>
        </div>
    @endforelse
    </div>
</div>

@endsection