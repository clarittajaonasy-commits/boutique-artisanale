@extends('admin.layout')
@section('titre', 'Gestion des Clients')
@section('contenu')

{{-- Header Premium --}}
<div style="margin-bottom:32px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:8px">
                <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 25px rgba(201,168,76,0.3);position:relative">
                    <i class="bi bi-people-fill" style="color:#fff;font-size:1.5rem"></i>
                    <div style="position:absolute;top:-4px;right:-4px;width:20px;height:20px;background:#2ecc71;border:3px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center">
                        <span style="color:#fff;font-size:0.7rem;font-weight:700">{{ $clients->total() }}</span>
                    </div>
                </div>
                <div>
                    <h1 style="font-family:'Playfair Display',serif;font-size:2.5rem;
                               color:var(--text-color);margin:0;font-weight:700">
                        Gestion des Clients
                    </h1>
                    <p style="color:var(--text-muted);font-size:1rem;letter-spacing:0.02em;margin:0">
                        Base de données clients
                    </p>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:12px">
            <button onclick="refreshClients()" 
                    style="background:linear-gradient(135deg, #3498db 0%, #2980b9 100%);color:#fff;border:none;padding:12px 20px;border-radius:12px;font-weight:600;font-size:0.85rem;letter-spacing:0.02em;display:inline-flex;align-items:center;gap:8px;box-shadow:0 6px 20px rgba(52,152,219,0.3);transition:all 0.3s ease;cursor:pointer"
                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(52,152,219,0.4)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 6px 20px rgba(52,152,219,0.3)'">
                <i class="bi bi-arrow-clockwise"></i>
                Actualiser
            </button>
        </div>
    </div>
</div>

{{-- Stats Cards Premium --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:32px">
    @php
        $totalClients = $clients->total();
        $newClients = $clients->where('created_at', '>=', now()->subDays(30))->count();
        $activeClients = $clients->filter(function($client) {
            return $client->commandes_count > 0;
        })->count();
        $vipClients = $clients->filter(function($client) {
            return $client->commandes_count >= 5;
        })->count();
    @endphp
    
    {{-- Total Clients --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, var(--or) 0%, #b8942f 100%)"></div>
        <div style="background:linear-gradient(135deg, #fff8e1 0%, var(--or) 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(201,168,76,0.3)">
            <i class="bi bi-people-fill" style="color:#fff;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:var(--or);margin-bottom:4px">
            {{ $totalClients }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            Total Clients
        </div>
    </div>

    {{-- Nouveaux Clients --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, #2ecc71 0%, #27ae60 100%)"></div>
        <div style="background:linear-gradient(135deg, #e8f5e9 0%, #2ecc71 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(46,204,113,0.3)">
            <i class="bi bi-person-plus-fill" style="color:#fff;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:#2ecc71;margin-bottom:4px">
            {{ $newClients }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            30 derniers jours
        </div>
        @if($newClients > 0)
        <div style="position:absolute;top:12px;right:12px;width:8px;height:8px;background:#2ecc71;border-radius:50%;animation:pulse 2s infinite"></div>
        @endif
    </div>

    {{-- Clients Actifs --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, #3498db 0%, #2980b9 100%)"></div>
        <div style="background:linear-gradient(135deg, #e3f2fd 0%, #3498db 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(52,152,219,0.3)">
            <i class="bi bi-cart-check-fill" style="color:#fff;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:#3498db;margin-bottom:4px">
            {{ $activeClients }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            Clients Actifs
        </div>
    </div>

    {{-- Clients VIP --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, #9c27b0 0%, #7b1fa2 100%)"></div>
        <div style="background:linear-gradient(135deg, #f3e5f5 0%, #9c27b0 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(156,39,176,0.3)">
            <i class="bi bi-award-fill" style="color:#fff;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:#9c27b0;margin-bottom:4px">
            {{ $vipClients }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            Clients VIP
        </div>
        @if($vipClients > 0)
        <div style="position:absolute;top:12px;right:12px;width:8px;height:8px;background:#9c27b0;border-radius:50%"></div>
        @endif
    </div>
</div>

{{-- Tableau Premium --}}
<div style="background:#fff;border-radius:16px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.08);overflow:hidden">

    {{-- En-tête tableau --}}
    <div style="background:linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);padding:24px 32px;display:flex;align-items:center;justify-content:space-between">
        <div style="display:flex;align-items:center;gap:16px">
            <div style="background:var(--or);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(201,168,76,0.3)">
                <i class="bi bi-people" style="color:var(--noir);font-size:1.3rem"></i>
            </div>
            <div>
                <h3 style="color:#fff;font-size:1.3rem;font-weight:600;margin:0">Liste des clients</h3>
                <p style="color:#ccc;font-size:0.85rem;margin:0">Gérez votre base de clients</p>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:16px">
            <span style="color:var(--or);font-size:0.85rem;font-weight:600;background:rgba(201,168,76,0.1);padding:6px 12px;border-radius:20px">
                Page {{ $clients->currentPage() }} / {{ $clients->lastPage() }}
            </span>
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);border-bottom:2px solid #e8e0d0">
                <th style="padding:20px 24px;font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#666;font-weight:700;text-align:left;border-right:1px solid #f0e8d8">
                    <i class="bi bi-person" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                    Client
                </th>
                <th style="padding:20px 24px;font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#666;font-weight:700;text-align:left;border-right:1px solid #f0e8d8">
                    <i class="bi bi-envelope" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                    Email
                </th>
                <th style="padding:20px 24px;font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#666;font-weight:700;text-align:center;border-right:1px solid #f0e8d8">
                    <i class="bi bi-shopping-bag" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                    Commandes
                </th>
                <th style="padding:20px 24px;font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#666;font-weight:700;text-align:center;border-right:1px solid #f0e8d8">
                    <i class="bi bi-calendar" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                    Inscrit le
                </th>
                <th style="padding:20px 24px;font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#666;font-weight:700;text-align:center">
                    <i class="bi bi-gear" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                    Actions
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            @php
                $isVip = $client->commandes_count >= 5;
                $isActive = $client->commandes_count > 0;
                $isNew = $client->created_at->diffInDays(now()) <= 30;
            @endphp
            <tr style="border-bottom:1px solid #f0e8d8;transition:all 0.3s ease"
                onmouseover="this.style.background='linear-gradient(90deg, #fafafa 0%, #f5f5f5 100%)';this.style.transform='scale(1.01)'"
                onmouseout="this.style.background='transparent';this.style.transform='scale(1)'">

                {{-- Client --}}
                <td style="padding:24px;border-right:1px solid #f8f8f8">
                    <div style="display:flex;align-items:center;gap:16px">
                        <div style="position:relative">
                            <div style="width:52px;height:52px;background:linear-gradient(135deg, {{ $isVip ? '#9c27b0' : 'var(--or)' }} 0%, {{ $isVip ? '#7b1fa2' : '#b8942f' }} 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba({{ $isVip ? '156,39,176' : '201,168,76' }},0.3);flex-shrink:0">
                                <span style="color:#fff;font-weight:700;font-size:1.2rem">{{ strtoupper(substr($client->name, 0, 1)) }}</span>
                            </div>
                            @if($isActive)
                            <div style="position:absolute;bottom:2px;right:2px;width:14px;height:14px;background:#2ecc71;border:3px solid #fff;border-radius:50%"></div>
                            @endif
                        </div>
                        <div>
                            <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--noir);margin-bottom:4px">
                                {{ $client->name }}
                            </div>
                            <div style="display:flex;align-items:center;gap:8px">
                                @if($isVip)
                                <span style="background:linear-gradient(135deg, #f3e5f5 0%, #ce93d8 100%);color:#6a1b9a;font-size:0.65rem;padding:3px 8px;border-radius:12px;font-weight:600;letter-spacing:0.05em">
                                    <i class="bi bi-award-fill" style="font-size:0.7rem;margin-right:2px"></i>VIP
                                </span>
                                @endif
                                @if($isNew)
                                <span style="background:linear-gradient(135deg, #e8f5e9 0%, #a5d6a7 100%);color:#1b5e20;font-size:0.65rem;padding:3px 8px;border-radius:12px;font-weight:600;letter-spacing:0.05em">
                                    <i class="bi bi-star-fill" style="font-size:0.7rem;margin-right:2px"></i>Nouveau
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>

                {{-- Email --}}
                <td style="padding:24px;border-right:1px solid #f8f8f8">
                    <div style="display:flex;align-items:center;gap:12px">
                        <div style="background:linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(33,150,243,0.2);flex-shrink:0">
                            <i class="bi bi-envelope-fill" style="color:#1976d2;font-size:1rem"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;color:var(--noir);font-size:0.95rem;margin-bottom:2px">{{ $client->email }}</div>
                            <div style="font-size:0.7rem;color:#666;display:flex;align-items:center;gap:4px">
                                <i class="bi bi-check-circle-fill" style="color:#2ecc71;font-size:0.7rem"></i>
                                Vérifié
                            </div>
                        </div>
                    </div>
                </td>

                {{-- Commandes --}}
                <td style="padding:24px;text-align:center;border-right:1px solid #f8f8f8">
                    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;padding:12px 16px;border-radius:12px;display:inline-block;box-shadow:0 2px 8px rgba(0,0,0,0.05);min-width:100px">
                        <div style="font-size:1.4rem;font-weight:700;color:var(--or);margin-bottom:2px">
                            {{ $client->commandes_count }}
                        </div>
                        <div style="font-size:0.7rem;color:#666;text-transform:uppercase;letter-spacing:0.5px;font-weight:500">
                            @if($client->commandes_count == 0)
                                Aucune
                            @elseif($client->commandes_count == 1)
                                Commande
                            @else
                                Commandes
                            @endif
                        </div>
                    </div>
                </td>

                {{-- Date --}}
                <td style="padding:24px;text-align:center;border-right:1px solid #f8f8f8">
                    <div style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);padding:10px 14px;border-radius:10px;border:1px solid #dee2e6">
                        <div style="font-weight:600;color:var(--noir);font-size:0.9rem;margin-bottom:2px">
                            {{ $client->created_at->format('d/m/Y') }}
                        </div>
                        <div style="font-size:0.7rem;color:#6c757d;display:flex;align-items:center;justify-content:center;gap:4px">
                            <i class="bi bi-clock" style="font-size:0.7rem"></i>
                            {{ $client->created_at->format('H:i') }}
                        </div>
                    </div>
                </td>

                {{-- Actions --}}
                <td style="padding:24px;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap">
                        <a href="{{ route('admin.clients.show', $client) }}" 
                           style="background:linear-gradient(135deg, #3498db 0%, #2980b9 100%);color:#fff;text-decoration:none;padding:8px 12px;border-radius:8px;font-size:0.75rem;font-weight:600;box-shadow:0 2px 8px rgba(52,152,219,0.3);transition:all 0.3s ease;display:inline-flex;align-items:center;gap:4px"
                           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px rgba(52,152,219,0.4)'"
                           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(52,152,219,0.3)'">
                            <i class="bi bi-eye" style="font-size:0.8rem"></i>
                            Voir
                        </a>
                        <a href="{{ route('admin.clients.edit', $client) }}"
                           style="background:linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);color:#fff;text-decoration:none;padding:10px 16px;border-radius:12px;font-size:0.8rem;font-weight:700;box-shadow:0 4px 15px rgba(46,204,113,0.3);transition:all 0.3s ease;display:inline-flex;align-items:center;gap:6px;border:2px solid transparent;position:relative;overflow:hidden"
                           onmouseover="this.style.transform='translateY(-3px) scale(1.05)';this.style.boxShadow='0 8px 25px rgba(46,204,113,0.4)';this.style.borderColor='rgba(255,255,255,0.3)'"
                           onmouseout="this.style.transform='translateY(0) scale(1)';this.style.boxShadow='0 4px 15px rgba(46,204,113,0.3)';this.style.borderColor='transparent'">
                            <i class="bi bi-pencil-square" style="font-size:0.9rem;transition:transform 0.3s ease"></i>
                            <span style="position:relative;z-index:1">Modifier</span>
                            <div style="position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);transition:left 0.6s ease"
                                 onmouseover="this.parentElement.style.left='100%'"
                                 onmouseout="this.parentElement.style.left='-100%'"></div>
                        </a>
                        <form method="POST"
                              action="{{ route('admin.clients.destroy', $client) }}"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.')"
                              style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="background:linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);color:#fff;border:none;padding:8px 12px;border-radius:8px;font-size:0.75rem;font-weight:600;cursor:pointer;box-shadow:0 2px 8px rgba(231,76,60,0.3);transition:all 0.3s ease;display:inline-flex;align-items:center;gap:4px"
                                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px rgba(231,76,60,0.4)'"
                                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(231,76,60,0.3)'">
                                <i class="bi bi-trash" style="font-size:0.8rem"></i>
                                Supprimer
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:80px;text-align:center">
                    <div style="color:#999;font-size:1.1rem">
                        <i class="bi bi-people" style="font-size:4rem;display:block;color:#ddd;margin-bottom:20px"></i>
                        <div style="font-weight:700;margin-bottom:8px;font-size:1.3rem">Aucun client inscrit</div>
                        <div style="font-size:0.9rem;color:#aaa">Les clients apparaîtront ici dès qu'ils s'inscriront sur votre boutique</div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:32px;display:flex;justify-content:center">
    {{ $clients->links() }}
</div>

<style>
/* Animation pulse */
@keyframes pulse {
    0% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.2);
        opacity: 0.7;
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

/* Style pour les liens de pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.pagination .page-link {
    color: var(--noir);
    border: 1px solid #e8e0d0;
    padding: 10px 16px;
    margin: 0;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
}

.pagination .page-link:hover {
    background: linear-gradient(135deg, var(--or) 0%, #b8942f 100%);
    border-color: var(--or);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(201,168,76,0.3);
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);
    border-color: var(--noir);
    color: var(--or);
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.pagination .page-item.disabled .page-link {
    color: #ccc;
    background: #f8f9fa;
    border-color: #e8e0d0;
    cursor: not-allowed;
}

/* Amélioration responsive */
@media (max-width: 768px) {
    .pagination .page-link {
        padding: 8px 12px;
        font-size: 0.8rem;
        min-width: 36px;
    }
}
</style>

<script>
function refreshClients() {
    // Fonction d'actualisation des clients
    location.reload();
}
</script>

@endsection
