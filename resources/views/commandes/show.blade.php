@extends('layouts.app')
@section('titre', 'Commande ' . $commande->numero)
@section('contenu')

<div class="mb-4">
    <a href="{{ route('commandes.index') }}"
       style="color:#666;text-decoration:none;font-size:0.82rem;
              letter-spacing:0.08em;text-transform:uppercase;
              display:inline-flex;align-items:center;gap:8px;padding:8px 16px;
              background:#f8f8f8;border-radius:8px;transition:all 0.3s;"
       onmouseover="this.style.background='#f0f0f0';this.style.transform='translateY(-1px)'"
       onmouseout="this.style.background='#f8f8f8';this.style.transform='translateY(0)'">
        <i class="bi bi-arrow-left"></i> Retour à mes commandes
    </a>
</div>

<div style="display:flex;align-items:baseline;gap:16px;margin-bottom:8px">
    <h2 class="page-title" style="margin:0;font-size:2.2rem;color:var(--noir);font-weight:700">Commande {{ $commande->numero }}</h2>
</div>
<p class="page-sub" style="font-size:0.95rem;color:#666;letter-spacing:0.04em">{{ $commande->created_at->format('d/m/Y à H:i') }}</p>

<div class="row g-4">
    {{-- Produits commandés --}}
    <div class="col-lg-7">
        <div style="background:#fff;border:1px solid #e8e0d0;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08);overflow:hidden;margin-bottom:24px">
            <div style="background:var(--noir);padding:20px 24px;
                        display:flex;align-items:center;gap:12px">
                <i class="bi bi-box-seam" style="color:var(--or);font-size:1.1rem"></i>
                <span style="color:var(--or);font-size:0.78rem;
                             letter-spacing:0.15em;text-transform:uppercase;font-weight:600">
                    Produits commandés
                </span>
            </div>
            <div style="padding:4px;background:linear-gradient(135deg, #faf8f3 0%, #f5f0e8 100%)"></div>
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="background:linear-gradient(135deg, #faf8f3 0%, #f5f0e8 100%)">
                        <th style="width:45%;padding:18px 28px;font-size:0.74rem;letter-spacing:0.10em;
                                   text-transform:uppercase;color:#555;font-weight:700;
                                   text-align:left;border-bottom:3px solid #e8e0d0;border-right:1px solid #f0e8d8">
                            <i class="bi bi-box-seam" style="margin-right:8px;color:var(--or);font-size:0.9rem"></i>
                            Produit
                        </th>
                        <th style="width:20%;padding:18px 20px;font-size:0.74rem;letter-spacing:0.10em;
                                   text-transform:uppercase;color:#555;font-weight:600;
                                   text-align:center;border-bottom:3px solid #e8e0d0;border-right:1px solid #f0e8d8">
                            Prix unitaire
                        </th>
                        <th style="width:15%;padding:18px 20px;font-size:0.74rem;letter-spacing:0.10em;
                                   text-transform:uppercase;color:#555;font-weight:600;
                                   text-align:center;border-bottom:3px solid #e8e0d0;border-right:1px solid #f0e8d8">
                            Quantité
                        </th>
                        <th style="width:20%;padding:18px 28px;font-size:0.74rem;letter-spacing:0.10em;
                                   text-transform:uppercase;color:#555;font-weight:700;
                                   text-align:right;border-bottom:3px solid #e8e0d0">
                            Sous-total
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commande->items as $item)
                    <tr style="border-bottom:1px solid #f0e8d8;transition:all 0.3s ease"
                        onmouseover="this.style.background='linear-gradient(90deg, #fafafa 0%, #f5f5f5 100%)';this.style.transform='scale(1.01)'"
                        onmouseout="this.style.background='transparent';this.style.transform='scale(1)'">
                        <td style="padding:24px 28px;border-right:1px solid #f8f8f8">
                            <div style="display:flex;align-items:center;gap:16px">
                                @if($item->produit->image)
                                    <img src="{{ asset('storage/'.$item->produit->image) }}"
                                         style="width:60px;height:60px;object-fit:cover;
                                                border:2px solid #e8e0d0;border-radius:8px;flex-shrink:0;
                                                box-shadow:0 3px 10px rgba(0,0,0,0.12);transition:transform 0.3s"
                                                 onmouseover="this.style.transform='rotate(2deg) scale(1.05)'"
                                                 onmouseout="this.style.transform='rotate(0deg) scale(1)'">
                                @else
                                    <div style="width:60px;height:60px;background:linear-gradient(135deg, #f0e8d8 0%, #e8e0d0 100%);
                                                display:flex;align-items:center;
                                                justify-content:center;font-size:1.6rem;
                                                flex-shrink:0;border-radius:8px;border:2px solid #e8e0d0;
                                                box-shadow:0 3px 10px rgba(0,0,0,0.12)">🏺</div>
                                @endif
                                <div style="flex:1">
                                    <span style="font-family:'Playfair Display',serif;
                                                 font-size:1rem;color:var(--noir);font-weight:600;display:block;line-height:1.3">
                                        {{ $item->produit->nom }}
                                    </span>
                                    <span style="font-size:0.75rem;color:#888;font-style:italic">
                                        Réf: {{ $item->produit->id }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td style="padding:24px 20px;text-align:center;border-right:1px solid #f8f8f8;
                                   color:#444;font-size:0.95rem;font-weight:600">
                            <div style="background:#f8f5f0;padding:6px 10px;border-radius:6px;border:1px solid #e8e0d0">
                                {{ number_format($item->prix_unitaire, 0, ',', ' ') }}
                                <span style="font-size:0.7rem;color:#666;font-weight:400">Ar</span>
                            </div>
                        </td>
                        <td style="padding:24px 20px;text-align:center;border-right:1px solid #f8f8f8">
                            <span style="background:linear-gradient(135deg, #f8f5f0 0%, #e8e0d0 100%);border:2px solid #e8e0d0;
                                         padding:6px 14px;font-size:0.85rem;border-radius:20px;
                                         font-weight:700;color:var(--noir);box-shadow:0 2px 6px rgba(0,0,0,0.1)">
                                {{ $item->quantite }}
                            </span>
                        </td>
                        <td style="padding:24px 28px;text-align:right;
                                   font-family:'Playfair Display',serif;
                                   font-size:1.15rem;color:var(--or);font-weight:700">
                            <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);padding:6px 12px;border-radius:6px;border:1px solid #e8e0d0;display:inline-block">
                                {{ number_format($item->prix_unitaire * $item->quantite, 0, ',', ' ') }}
                                <span style="font-size:0.75rem;color:#666;font-weight:400">Ar</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:linear-gradient(135deg, #f8f5f0 0%, #e8e0d0 100%);border-top:4px solid var(--or);box-shadow:0 -4px 20px rgba(201,168,76,0.3);position:relative">
                        <td colspan="4" style="padding:0;position:relative">
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:28px 32px;background:linear-gradient(135deg, rgba(201,168,76,0.05) 0%, rgba(201,168,76,0.1) 100%)">
                                <div style="display:flex;align-items:center;gap:12px">
                                    <div style="background:var(--or);width:48px;height:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(201,168,76,0.3)">
                                        <i class="bi bi-calculator" style="color:#fff;font-size:1.2rem"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:0.88rem;letter-spacing:0.06em;text-transform:uppercase;color:#444;font-weight:700;margin-bottom:2px">
                                            Total commande
                                        </div>
                                        <div style="font-size:0.75rem;color:#666;font-style:italic">
                                            Incluant tous les frais
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align:right">
                                    <div style="font-family:'Playfair Display',serif;font-size:0.9rem;color:#666;margin-bottom:4px">
                                        Montant à régler
                                    </div>
                                    <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;padding:16px 28px;border-radius:12px;display:inline-block;box-shadow:0 6px 20px rgba(201,168,76,0.4);position:relative;overflow:hidden">
                                        <div style="position:absolute;top:0;left:0;width:100%;height:2px;background:linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent)"></div>
                                        {{ number_format($commande->total, 0, ',', ' ') }} Ar
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Résumé + Paiement --}}
    <div class="col-lg-5">
        {{-- Résumé --}}
        <div style="background:#fff;border:1px solid #e8e0d0;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08);overflow:hidden;margin-bottom:24px">
            <div style="background:var(--noir);padding:20px 24px;
                        display:flex;align-items:center;gap:12px">
                <i class="bi bi-receipt" style="color:var(--or);font-size:1.1rem"></i>
                <span style="color:var(--or);font-size:0.78rem;
                             letter-spacing:0.15em;text-transform:uppercase;font-weight:600">
                    Résumé
                </span>
            </div>
            <div style="padding:24px">
                @php
                    $badges = [
                        'en_attente' => ['bg'=>'#fff8e1','color'=>'#8a6a00','border'=>'#f0c040','label'=>'En attente'],
                        'payee'      => ['bg'=>'#e3f2fd','color'=>'#0d47a1','border'=>'#90caf9','label'=>'Payée'],
                        'expediee'   => ['bg'=>'#e8eaf6','color'=>'#283593','border'=>'#9fa8da','label'=>'Expédiée'],
                        'livree'     => ['bg'=>'#e8f5e9','color'=>'#1b5e20','border'=>'#a5d6a7','label'=>'Livrée'],
                        'annulee'    => ['bg'=>'#ffebee','color'=>'#b71c1c','border'=>'#ef9a9a','label'=>'Annulée'],
                    ];
                    $badge = $badges[$commande->statut] ?? ['bg'=>'#f5f5f5','color'=>'#666','border'=>'#ddd','label'=>$commande->statut];
                @endphp

                <div style="display:flex;justify-content:space-between;
                            align-items:center;margin-bottom:18px;
                            padding-bottom:18px;border-bottom:1px solid #f0e8d8">
                    <span style="color:#666;font-size:0.78rem;
                                 letter-spacing:0.08em;text-transform:uppercase;font-weight:600">
                        Statut
                    </span>
                    <span style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};
                                 border:1px solid {{ $badge['border'] }};
                                 font-size:0.75rem;padding:6px 14px;letter-spacing:0.06em;
                                 border-radius:20px;font-weight:600">
                        {{ $badge['label'] }}
                    </span>
                </div>

                <div style="display:flex;justify-content:space-between;
                            align-items:center;margin-bottom:18px;
                            padding-bottom:18px;border-bottom:1px solid #f0e8d8">
                    <span style="color:#666;font-size:0.78rem;
                                 letter-spacing:0.08em;text-transform:uppercase;font-weight:600">
                        Numéro
                    </span>
                    <span style="font-family:'Playfair Display',serif;font-weight:600;color:var(--noir);font-size:1.05rem">
                        {{ $commande->numero }}
                    </span>
                </div>

                <div style="display:flex;justify-content:space-between;
                            align-items:center;margin-bottom:18px;
                            padding-bottom:18px;border-bottom:1px solid #f0e8d8">
                    <span style="color:#666;font-size:0.78rem;
                                 letter-spacing:0.08em;text-transform:uppercase;font-weight:600">
                        Date
                    </span>
                    <span style="font-size:0.95rem;color:var(--noir);font-weight:500">
                        {{ $commande->created_at->format('d/m/Y') }}
                    </span>
                </div>

                @if($commande->adresse_livraison)
                <div style="margin-bottom:18px;padding-bottom:18px;
                            border-bottom:1px solid #f0e8d8">
                    <span style="color:#666;font-size:0.78rem;display:block;
                                 letter-spacing:0.08em;text-transform:uppercase;
                                 margin-bottom:8px;font-weight:600">
                        Adresse
                    </span>
                    <span style="font-size:0.95rem;color:var(--noir);line-height:1.5">
                        {{ $commande->adresse_livraison }}
                    </span>
                </div>
                @endif

                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:8px">
                    <span style="font-size:0.88rem;font-weight:700;letter-spacing:0.06em;color:var(--noir)">
                        Total
                    </span>
                    <span style="font-family:'Playfair Display',serif;
                                 font-size:1.4rem;color:var(--or);font-weight:700">
                        {{ number_format($commande->total, 0, ',', ' ') }} Ar
                    </span>
                </div>
            </div>
        </div>

        {{-- Paiement --}}
        @if($commande->paiement)
        <div style="background:#fff;border:1px solid #e8e0d0;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08);overflow:hidden;margin-bottom:24px">
            <div style="background:var(--noir);padding:20px 24px;
                        display:flex;align-items:center;gap:12px">
                <i class="bi bi-credit-card" style="color:var(--or);font-size:1.1rem"></i>
                <span style="color:var(--or);font-size:0.78rem;
                             letter-spacing:0.15em;text-transform:uppercase;font-weight:600">
                    Paiement
                </span>
            </div>
            <div style="padding:24px">
                <div style="display:flex;justify-content:space-between;
                            align-items:center;margin-bottom:16px">
                    <span style="color:#666;font-size:0.78rem;
                                 letter-spacing:0.08em;text-transform:uppercase;font-weight:600">
                        Méthode
                    </span>
                    <span style="font-size:0.95rem;font-weight:600;color:var(--noir)">
                        {{ ucfirst(str_replace('_', ' ', $commande->paiement->methode)) }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="color:#666;font-size:0.78rem;
                                 letter-spacing:0.08em;text-transform:uppercase;font-weight:600">
                        Référence
                    </span>
                    <span style="font-size:0.82rem;color:#555;font-family:monospace;background:#f8f8f8;padding:4px 8px;border-radius:4px">
                        {{ $commande->paiement->reference }}
                    </span>
                </div>
            </div>
        </div>
        @endif

        {{-- Bouton --}}
        <a href="{{ route('produits.index') }}" class="btn-or"
           style="text-decoration:none;padding:16px;font-size:0.82rem;
                  letter-spacing:0.12em;width:100%;display:block;text-align:center;
                  border-radius:8px;font-weight:600;transition:all 0.3s;"
           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(201,168,76,0.3)'"
           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
            <i class="bi bi-arrow-left me-2"></i>Continuer mes achats
        </a>
    </div>
</div>

@endsection