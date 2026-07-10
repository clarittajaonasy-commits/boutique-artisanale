@extends('admin.layout')
@section('titre', 'Dashboard Admin')
@section('contenu')

<div style="margin-bottom:32px">
    <h2 style="font-size:2.5rem;color:var(--text-color);font-weight:700;margin-bottom:8px;font-family:'Playfair Display',serif">
        <i class="bi bi-speedometer2" style="color:var(--or);margin-right:12px"></i>
        Dashboard Administrateur
    </h2>
    <p style="color:var(--text-muted);font-size:1.1rem;letter-spacing:0.02em;margin:0">Vue d'ensemble et statistiques de la boutique</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-lg-3 col-md-6">
        <div style="background:linear-gradient(135deg, #fff 0%, #f8f8f8 100%);border-radius:16px;padding:24px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.12);transition:all 0.3s ease;position:relative;overflow:hidden"
             onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,0.15)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 30px rgba(0,0,0,0.12)'">
            <div style="position:absolute;top:0;right:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(201,168,76,0.1) 0%, rgba(201,168,76,0.05) 100%);border-radius:0 16px 0 50px"></div>
            <div style="position:relative;z-index:1">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
                    <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(201,168,76,0.3)">
                        <i class="bi bi-box-seam" style="color:#fff;font-size:1.4rem"></i>
                    </div>
                    <span style="color:#999;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em">Total</span>
                </div>
                <div style="font-size:2.2rem;font-weight:700;color:var(--noir);margin-bottom:4px;line-height:1">
                    {{ $totalProduits }}
                </div>
                <div style="color:#666;font-size:0.95rem;font-weight:500">Produits</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div style="background:linear-gradient(135deg, #fff 0%, #f8f8f8 100%);border-radius:16px;padding:24px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.12);transition:all 0.3s ease;position:relative;overflow:hidden"
             onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,0.15)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 30px rgba(0,0,0,0.12)'">
            <div style="position:absolute;top:0;right:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(52,152,219,0.1) 0%, rgba(52,152,219,0.05) 100%);border-radius:0 16px 0 50px"></div>
            <div style="position:relative;z-index:1">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
                    <div style="background:linear-gradient(135deg, #3498db 0%, #2980b9 100%);width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(52,152,219,0.3)">
                        <i class="bi bi-cart-check" style="color:#fff;font-size:1.4rem"></i>
                    </div>
                    <span style="color:#999;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em">Total</span>
                </div>
                <div style="font-size:2.2rem;font-weight:700;color:var(--noir);margin-bottom:4px;line-height:1">
                    {{ $totalCommandes }}
                </div>
                <div style="color:#666;font-size:0.95rem;font-weight:500">Commandes</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div style="background:linear-gradient(135deg, #fff 0%, #f8f8f8 100%);border-radius:16px;padding:24px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.12);transition:all 0.3s ease;position:relative;overflow:hidden"
             onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,0.15)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 30px rgba(0,0,0,0.12)'">
            <div style="position:absolute;top:0;right:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(46,204,113,0.1) 0%, rgba(46,204,113,0.05) 100%);border-radius:0 16px 0 50px"></div>
            <div style="position:relative;z-index:1">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
                    <div style="background:linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(46,204,113,0.3)">
                        <i class="bi bi-truck" style="color:#fff;font-size:1.4rem"></i>
                    </div>
                    <span style="color:#999;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em">Total</span>
                </div>
                <div style="font-size:2.2rem;font-weight:700;color:var(--noir);margin-bottom:4px;line-height:1">
                    {{ $commandesLivrees }}
                </div>
                <div style="color:#666;font-size:0.95rem;font-weight:500">Livrées</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div style="background:linear-gradient(135deg, #fff 0%, #f8f8f8 100%);border-radius:16px;padding:24px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.12);transition:all 0.3s ease;position:relative;overflow:hidden"
             onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,0.15)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 30px rgba(0,0,0,0.12)'">
            <div style="position:absolute;top:0;right:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(231,76,60,0.1) 0%, rgba(231,76,60,0.05) 100%);border-radius:0 16px 0 50px"></div>
            <div style="position:relative;z-index:1">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
                    <div style="background:linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(231,76,60,0.3)">
                        <i class="bi bi-currency-dollar" style="color:#fff;font-size:1.4rem"></i>
                    </div>
                    <span style="color:#999;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em">Total</span>
                </div>
                <div style="font-size:1.8rem;font-weight:700;color:var(--noir);margin-bottom:4px;line-height:1">
                    {{ number_format($chiffreAffaires, 0, ',', ' ') }}
                </div>
                <div style="color:#666;font-size:0.95rem;font-weight:500">Chiffre d'affaires (Ar)</div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-3 mb-5">
    <a href="{{ route('admin.create') }}" 
       style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;text-decoration:none;padding:14px 28px;border-radius:12px;font-weight:600;font-size:0.95rem;letter-spacing:0.02em;display:inline-flex;align-items:center;gap:10px;box-shadow:0 4px 15px rgba(201,168,76,0.3);transition:all 0.3s ease;border:none"
       onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(201,168,76,0.4)'"
       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.3)'">
        <i class="bi bi-plus-circle" style="font-size:1.1rem"></i>
        Ajouter un produit
    </a>
    <a href="{{ route('admin.commandes') }}" 
       style="background:linear-gradient(135deg, #3498db 0%, #2980b9 100%);color:#fff;text-decoration:none;padding:14px 28px;border-radius:12px;font-weight:600;font-size:0.95rem;letter-spacing:0.02em;display:inline-flex;align-items:center;gap:10px;box-shadow:0 4px 15px rgba(52,152,219,0.3);transition:all 0.3s ease;border:none"
       onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(52,152,219,0.4)'"
       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(52,152,219,0.3)'">
        <i class="bi bi-list-check" style="font-size:1.1rem"></i>
        Gérer les commandes
    </a>
</div>

<div style="background:#fff;border-radius:16px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.08);overflow:hidden">
    <div style="background:linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);padding:20px 28px;display:flex;align-items:center;gap:12px">
        <div style="background:var(--or);width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(201,168,76,0.3)">
            <i class="bi bi-clock-history" style="color:#fff;font-size:1.2rem"></i>
        </div>
        <div>
            <h3 style="color:#fff;font-size:1.2rem;font-weight:600;margin:0">Commandes récentes</h3>
            <p style="color:#ccc;font-size:0.85rem;margin:0">Dernières transactions enregistrées</p>
        </div>
    </div>
    <div style="padding:0">
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="background:linear-gradient(135deg, #f8f8f8 0%, #f0f0f0 100%)">
                    <th style="padding:16px 24px;font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#555;text-align:left;border-bottom:2px solid #e8e0d0">
                        <i class="bi bi-hash" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                        Numéro
                    </th>
                    <th style="padding:16px 24px;font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#555;text-align:left;border-bottom:2px solid #e8e0d0">
                        <i class="bi bi-person" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                        Client
                    </th>
                    <th style="padding:16px 24px;font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#555;text-align:right;border-bottom:2px solid #e8e0d0">
                        <i class="bi bi-currency-dollar" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                        Total
                    </th>
                    <th style="padding:16px 24px;font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#555;text-align:center;border-bottom:2px solid #e8e0d0">
                        <i class="bi bi-flag" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                        Statut
                    </th>
                    <th style="padding:16px 24px;font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#555;text-align:center;border-bottom:2px solid #e8e0d0">
                        <i class="bi bi-calendar" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                        Date
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandesRecentes as $commande)
                @php
                    $badges = [
                        'en_attente' => ['bg'=>'#fff8e1','color'=>'#8a6a00','border'=>'#f0c040','label'=>'En attente'],
                        'payee' => ['bg'=>'#e3f2fd','color'=>'#0d47a1','border'=>'#90caf9','label'=>'Payée'],
                        'expediee' => ['bg'=>'#e8eaf6','color'=>'#283593','border'=>'#9fa8da','label'=>'Expédiée'],
                        'livree' => ['bg'=>'#e8f5e9','color'=>'#1b5e20','border'=>'#a5d6a7','label'=>'Livrée'],
                        'annulee' => ['bg'=>'#ffebee','color'=>'#b71c1c','border'=>'#ef9a9a','label'=>'Annulée'],
                    ];
                    $badge = $badges[$commande->statut] ?? ['bg'=>'#f5f5f5','color'=>'#666','border'=>'#ddd','label'=>$commande->statut];
                @endphp
                <tr style="border-bottom:1px solid #f0e8d8;transition:all 0.3s ease;position:relative"
                    onmouseover="this.style.background='linear-gradient(90deg, #fafafa 0%, #f5f5f5 100%)';this.style.transform='scale(1.01)'"
                    onmouseout="this.style.background='transparent';this.style.transform='scale(1)'">
                    <td style="padding:24px 24px;border-right:1px solid #f8f8f8">
                        <div style="display:flex;align-items:center;gap:12px">
                            <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(201,168,76,0.3)">
                                <span style="color:#fff;font-weight:700;font-size:0.75rem">#</span>
                            </div>
                            <div>
                                <div style="font-family:'Playfair Display',serif;font-size:1.15rem;font-weight:700;color:var(--noir);line-height:1.2">
                                    {{ $commande->numero }}
                                </div>
                                <div style="font-size:0.75rem;color:#999;font-style:italic">ID: {{ $commande->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:24px 24px;border-right:1px solid #f8f8f8">
                        <div style="display:flex;align-items:center;gap:12px">
                            <div style="width:40px;height:40px;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(102,126,234,0.3);position:relative">
                                <i class="bi bi-person-fill" style="color:#fff;font-size:1rem"></i>
                                <div style="position:absolute;bottom:0;right:0;width:12px;height:12px;background:#2ecc71;border:2px solid #fff;border-radius:50%"></div>
                            </div>
                            <div>
                                <div style="font-weight:600;color:var(--noir);font-size:0.95rem">{{ $commande->user->name }}</div>
                                <div style="font-size:0.75rem;color:#666">Client</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:24px 24px;text-align:right;border-right:1px solid #f8f8f8">
                        <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);padding:8px 16px;border-radius:8px;border:1px solid #e8e0d0;display:inline-block;box-shadow:0 2px 8px rgba(0,0,0,0.05);white-space:nowrap">
                            <span style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--or)">
                                {{ number_format($commande->total, 0, ',', ' ') }}Ar
                            </span>
                        </div>
                    </td>
                    <td style="padding:24px 24px;text-align:center;border-right:1px solid #f8f8f8">
                        @php
                            $statusIcons = [
                                'en_attente' => 'bi-clock-fill',
                                'payee' => 'bi-check-circle-fill', 
                                'expediee' => 'bi-truck',
                                'livree' => 'bi-check2-all',
                                'annulee' => 'bi-x-circle-fill'
                            ];
                            $icon = $statusIcons[$commande->statut] ?? 'bi-question-circle';
                        @endphp
                        <div style="display:inline-block;position:relative">
                            <div style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};border:2px solid {{ $badge['border'] }};font-size:0.75rem;padding:8px 16px;letter-spacing:0.04em;border-radius:25px;font-weight:700;box-shadow:0 3px 10px rgba(0,0,0,0.1);display:flex;align-items:center;gap:6px;transition:all 0.2s ease"
                                 onmouseover="this.style.transform='scale(1.05)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.15)'"
                                 onmouseout="this.style.transform='scale(1)';this.style.boxShadow='0 3px 10px rgba(0,0,0,0.1)'">
                                <i class="bi {{ $icon }}" style="font-size:0.8rem"></i>
                                {{ $badge['label'] }}
                            </div>
                            @if($commande->statut === 'en_attente')
                            <div style="position:absolute;-top-1;-right-1;width:8px;height:8px;background:#ff6b6b;border-radius:50%;animation:pulse 2s infinite"></div>
                            @endif
                        </div>
                    </td>
                    <td style="padding:24px 24px;text-align:center">
                        <div style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);padding:8px 12px;border-radius:8px;border:1px solid #dee2e6">
                            <div style="font-weight:600;color:var(--noir);font-size:0.9rem">{{ $commande->created_at->format('d/m/Y') }}</div>
                            <div style="font-size:0.75rem;color:#6c757d;display:flex;align-items:center;justify-content:center;gap:4px">
                                <i class="bi bi-clock" style="font-size:0.7rem"></i>
                                {{ $commande->created_at->format('H:i') }}
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:40px;text-align:center">
                        <div style="color:#999;font-size:1.1rem">
                            <i class="bi bi-inbox" style="font-size:2.5rem;margin-bottom:12px;display:block;color:#ccc"></i>
                            Aucune commande récente
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection