@extends('admin.layout')
@section('titre', 'Client — ' . $user->name)
@section('contenu')

<div style="margin-bottom:32px">
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
        <a href="{{ route('admin.clients.index') }}"
           style="color:#666;text-decoration:none;font-size:0.85rem;
                  letter-spacing:0.08em;text-transform:uppercase;
                  display:inline-flex;align-items:center;gap:8px;padding:8px 16px;
                  background:#f8f8f8;border-radius:8px;transition:all 0.3s;"
           onmouseover="this.style.background='#f0f0f0';this.style.transform='translateY(-1px)'"
           onmouseout="this.style.background='#f8f8f8';this.style.transform='translateY(0)'">
            <i class="bi bi-arrow-left"></i> Retour aux clients
        </a>
    </div>
    <div style="display:flex;align-items:center;gap:16px">
        <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(201,168,76,0.3)">
            <i class="bi bi-person-badge" style="color:#fff;font-size:1.3rem"></i>
        </div>
        <div>
            <h2 style="font-size:2.2rem;color:var(--text-color);font-weight:700;margin:0;font-family:'Playfair Display',serif">
                {{ $user->name }}
            </h2>
            <p style="color:var(--text-muted);font-size:1rem;letter-spacing:0.02em;margin:0">
                Fiche client détaillée
            </p>
        </div>
    </div>
</div>

<div style="display:flex;gap:32px">
    <div style="flex:0 0 350px">
        <div style="background:#fff;border-radius:16px;border:1px solid #e8e0d0;padding:32px;box-shadow:0 8px 30px rgba(0,0,0,0.08);position:relative">
            <div style="background:linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);margin:-32px -32px 24px -32px;padding:20px 32px;border-radius:16px 16px 0 0">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="background:var(--or);width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(201,168,76,0.3)">
                        <i class="bi bi-person-badge" style="color:#fff;font-size:1.1rem"></i>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1.1rem;font-weight:600;margin:0">Informations client</h3>
                        <p style="color:#ccc;font-size:0.8rem;margin:0">Profil utilisateur</p>
                    </div>
                </div>
            </div>
            
            <div style="text-align:center;margin-bottom:24px">
                <div style="width:80px;height:80px;background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(201,168,76,0.4);margin:0 auto 16px;position:relative">
                    <span style="color:#fff;font-weight:700;font-size:2rem">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <div style="position:absolute;bottom:2px;right:2px;width:16px;height:16px;background:#2ecc71;border:3px solid #fff;border-radius:50%"></div>
                </div>
                <h3 style="font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:var(--noir);margin-bottom:6px">
                    {{ $user->name }}
                </h3>
                <p style="color:#666;font-size:0.95rem;margin-bottom:4px">{{ $user->email }}</p>
                <div style="display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);padding:4px 12px;border-radius:20px;margin-top:8px">
                    <div style="width:6px;height:6px;background:#2ecc71;border-radius:50%"></div>
                    <span style="color:#1b5e20;font-size:0.75rem;font-weight:600">Actif</span>
                </div>
            </div>
            
            <div style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);border-radius:12px;padding:20px;margin-bottom:24px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <div style="display:flex;align-items:center;gap:8px">
                        <i class="bi bi-shield-check" style="color:var(--or);font-size:1rem"></i>
                        <span style="color:#666;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;font-weight:600">Rôle</span>
                    </div>
                    <span style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;padding:6px 14px;font-size:0.75rem;font-weight:600;border-radius:20px;box-shadow:0 2px 8px rgba(201,168,76,0.3)">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <div style="display:flex;align-items:center;gap:8px">
                        <i class="bi bi-calendar-event" style="color:var(--or);font-size:1rem"></i>
                        <span style="color:#666;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;font-weight:600">Inscrit le</span>
                    </div>
                    <span style="font-size:0.9rem;font-weight:600;color:var(--noir)">{{ $user->created_at->format('d/m/Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <div style="display:flex;align-items:center;gap:8px">
                        <i class="bi bi-shopping-bag" style="color:var(--or);font-size:1rem"></i>
                        <span style="color:#666;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;font-weight:600">Commandes</span>
                    </div>
                    <span style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);color:var(--or);font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;padding:4px 12px;border-radius:8px;border:1px solid #e8e0d0;box-shadow:0 2px 6px rgba(0,0,0,0.05)">
                        {{ $commandes->count() }}
                    </span>
                </div>
            </div>
            
            <div style="display:flex;gap:12px">
                <a href="{{ route('admin.clients.edit', $user) }}" 
                   style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;text-decoration:none;padding:12px 20px;border-radius:10px;font-weight:600;font-size:0.85rem;letter-spacing:0.02em;display:inline-flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 15px rgba(201,168,76,0.3);transition:all 0.3s ease;flex:1"
                   onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(201,168,76,0.4)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.3)'">
                    <i class="bi bi-pencil"></i>
                    Modifier
                </a>
            </div>
        </div>
    </div>

    <div style="flex:1;margin-left:32px">
        <div style="background:#fff;border-radius:16px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.08);overflow:hidden">
            <div style="background:linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);padding:20px 28px;display:flex;align-items:center;gap:12px">
                <div style="background:var(--or);width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(201,168,76,0.3)">
                    <i class="bi bi-box-seam" style="color:#fff;font-size:1.2rem"></i>
                </div>
                <div>
                    <h3 style="color:#fff;font-size:1.2rem;font-weight:600;margin:0">Commandes de {{ $user->name }}</h3>
                    <p style="color:#ccc;font-size:0.85rem;margin:0">Historique d'achats</p>
                </div>
            </div>
            <div style="padding:0">
                @forelse($commandes as $commande)
                @php
                    $badges = [
                        'en_attente' => ['bg'=>'#fff8e1','color'=>'#8a6a00','border'=>'#f0c040','label'=>'En attente','icon'=>'bi-clock-fill'],
                        'validée' => ['bg'=>'#f3e5f5','color'=>'#6a1b9a','border'=>'#ce93d8','label'=>'Validée','icon'=>'bi-check-circle'],
                        'payee' => ['bg'=>'#e3f2fd','color'=>'#0d47a1','border'=>'#90caf9','label'=>'Payée','icon'=>'bi-check-circle-fill'],
                        'expediee' => ['bg'=>'#e8eaf6','color'=>'#283593','border'=>'#9fa8da','label'=>'Expédiée','icon'=>'bi-truck'],
                        'livree' => ['bg'=>'#e8f5e9','color'=>'#1b5e20','border'=>'#a5d6a7','label'=>'Livrée','icon'=>'bi-check2-all'],
                        'annulee' => ['bg'=>'#ffebee','color'=>'#b71c1c','border'=>'#ef9a9a','label'=>'Annulée','icon'=>'bi-x-circle-fill'],
                    ];
                    $badge = $badges[$commande->statut] ?? ['bg'=>'#f5f5f5','color'=>'#666','border'=>'#ddd','label'=>$commande->statut,'icon'=>'bi-question-circle'];
                @endphp
                <div style="border-bottom:1px solid #f0e8d8;padding:24px;transition:all 0.3s ease"
                     onmouseover="this.style.background='linear-gradient(90deg, #fafafa 0%, #f5f5f5 100%)';this.style.transform='scale(1.01)'"
                     onmouseout="this.style.background='transparent';this.style.transform='scale(1)'">
                    <div style="display:flex;align-items:center;justify-content:space-between">
                        <div style="display:flex;align-items:center;gap:20px;flex:1">
                            <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(201,168,76,0.3)">
                                <span style="color:#fff;font-weight:700;font-size:0.9rem">#</span>
                            </div>
                            <div style="flex:1">
                                <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--noir);margin-bottom:4px">
                                    {{ $commande->numero }}
                                </div>
                                <div style="font-size:0.8rem;color:#666">
                                    <i class="bi bi-calendar" style="margin-right:4px"></i>
                                    {{ $commande->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:16px">
                            <div style="text-align:right">
                                <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--or);margin-bottom:2px">
                                    {{ number_format($commande->total, 0, ',', ' ') }}
                                </div>
                                <div style="font-size:0.7rem;color:#666;text-transform:uppercase;letter-spacing:0.5px">Ar</div>
                            </div>
                            <div style="display:inline-block;position:relative">
                                <span style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};border:2px solid {{ $badge['border'] }};font-size:0.75rem;padding:8px 16px;letter-spacing:0.04em;border-radius:25px;font-weight:700;box-shadow:0 3px 10px rgba(0,0,0,0.1);display:flex;align-items:center;gap:6px">
                                    <i class="bi {{ $badge['icon'] }}" style="font-size:0.8rem"></i>
                                    {{ $badge['label'] }}
                                </span>
                                @if($commande->statut === 'en_attente')
                                <div style="position:absolute;-top-1;-right-1;width:8px;height:8px;background:#ff6b6b;border-radius:50%;animation:pulse 2s infinite"></div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div style="padding:60px;text-align:center">
                    <div style="color:#999;font-size:1.1rem">
                        <i class="bi bi-box-seam" style="font-size:3rem;margin-bottom:16px;display:block;color:#ccc"></i>
                        <div style="font-weight:600;margin-bottom:8px">Aucune commande</div>
                        <div style="font-size:0.9rem;color:#aaa">Ce client n'a pas encore passé de commande</div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
/* Animation pour les indicateurs de statut en attente */
@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.2); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}
</style>

@endsection
