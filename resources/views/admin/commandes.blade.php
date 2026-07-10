@extends('admin.layout')
@section('titre', 'Admin — Commandes')
@section('contenu')

{{-- Header Premium --}}
<div style="margin-bottom:32px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:8px">
                <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 25px rgba(201,168,76,0.3);position:relative">
                    <i class="bi bi-receipt-cutoff" style="color:#fff;font-size:1.5rem"></i>
                    <div style="position:absolute;top:-4px;right:-4px;width:20px;height:20px;background:#2ecc71;border:3px solid #fff;border-radius:50%;display:flex;align-items:center;justify-content:center">
                        <span style="color:#fff;font-size:0.7rem;font-weight:700">{{ $commandes->total() }}</span>
                    </div>
                </div>
                <div>
                    <h1 style="font-family:'Playfair Display',serif;font-size:2.5rem;
                               color:var(--text-color);margin:0;font-weight:700">
                        Gestion des Commandes
                    </h1>
                    <p style="color:var(--text-muted);font-size:1rem;letter-spacing:0.02em;margin:0">
                        Tableau de bord des ventes
                    </p>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:12px">
            <button onclick="location.reload()"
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
        $enAttente = $commandes->where('statut','en_attente')->count();
        $validées = $commandes->where('statut','validée')->count();
        $payees    = $commandes->where('statut','payee')->count();
        $expediees = $commandes->where('statut','expediee')->count();
        $livrees   = $commandes->where('statut','livree')->count();
        $annulees  = $commandes->where('statut','annulee')->count();
    @endphp
    
    {{-- En attente --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, #f0c040 0%, #b8942f 100%)"></div>
        <div style="background:linear-gradient(135deg, #fff8e1 0%, #f0c040 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(240,192,64,0.3)">
            <i class="bi bi-clock-fill" style="color:#8a6a00;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:#8a6a00;margin-bottom:4px">
            {{ $enAttente }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            En attente
        </div>
        @if($enAttente > 0)
        <div style="position:absolute;top:12px;right:12px;width:8px;height:8px;background:#ff6b6b;border-radius:50%;animation:pulse 2s infinite"></div>
        @endif
    </div>

    {{-- Validées --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, #ce93d8 0%, #9c27b0 100%)"></div>
        <div style="background:linear-gradient(135deg, #f3e5f5 0%, #ce93d8 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(206,147,216,0.3)">
            <i class="bi bi-check-circle" style="color:#6a1b9a;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:#6a1b9a;margin-bottom:4px">
            {{ $validées }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            Validées
        </div>
    </div>

    {{-- Payées --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, #90caf9 0%, #0d47a1 100%)"></div>
        <div style="background:linear-gradient(135deg, #e3f2fd 0%, #90caf9 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(144,202,249,0.3)">
            <i class="bi bi-cash-stack" style="color:#0d47a1;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:#0d47a1;margin-bottom:4px">
            {{ $payees }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            Payées
        </div>
    </div>

    {{-- Livrées --}}
    <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;border-radius:16px;padding:24px;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.08)'">
        <div style="position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg, #a5d6a7 0%, #1b5e20 100%)"></div>
        <div style="background:linear-gradient(135deg, #e8f5e9 0%, #a5d6a7 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 15px rgba(165,214,167,0.3)">
            <i class="bi bi-check2-all" style="color:#1b5e20;font-size:1.3rem"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:#1b5e20;margin-bottom:4px">
            {{ $livrees }}
        </div>
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:#999;font-weight:600">
            Livrées
        </div>
        @if($livrees > 0)
        <div style="position:absolute;top:12px;right:12px;width:8px;height:8px;background:#2ecc71;border-radius:50%"></div>
        @endif
    </div>
</div>

{{-- Tableau --}}
<div style="background:#fff;border:1px solid #e8e0d0;overflow:hidden">

    <div style="background:var(--noir);padding:18px 24px;
                display:flex;align-items:center;justify-content:space-between">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="background:var(--or);width:36px;height:36px;
                        display:flex;align-items:center;justify-content:center">
                <i class="bi bi-list-check" style="color:var(--noir);font-size:1.1rem"></i>
            </div>
            <span style="color:#fff;font-size:0.78rem;letter-spacing:0.15em;
                         text-transform:uppercase">Toutes les commandes</span>
        </div>
        <span style="color:var(--or);font-size:0.72rem;letter-spacing:0.12em">
            Page {{ $commandes->currentPage() }} / {{ $commandes->lastPage() }}
        </span>
    </div>

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="background:#faf5ec;border-bottom:2px solid #e8e0d0">
                <th style="padding:14px 20px;font-size:0.65rem;letter-spacing:0.2em;
                           text-transform:uppercase;color:#999;font-weight:600;text-align:left">
                    Commande
                </th>
                <th style="padding:14px 20px;font-size:0.65rem;letter-spacing:0.2em;
                           text-transform:uppercase;color:#999;font-weight:600;text-align:left">
                    Client
                </th>
                <th style="padding:14px 20px;font-size:0.65rem;letter-spacing:0.2em;
                           text-transform:uppercase;color:#999;font-weight:600;text-align:center">
                    Articles
                </th>
                <th style="padding:14px 20px;font-size:0.65rem;letter-spacing:0.2em;
                           text-transform:uppercase;color:#999;font-weight:600;text-align:right">
                    Total
                </th>
                <th style="padding:14px 20px;font-size:0.65rem;letter-spacing:0.2em;
                           text-transform:uppercase;color:#999;font-weight:600;text-align:center">
                    Statut
                </th>
                <th style="padding:14px 20px;font-size:0.65rem;letter-spacing:0.2em;
                           text-transform:uppercase;color:#999;font-weight:600;text-align:center">
                    Date
                </th>
                <th style="padding:14px 20px;font-size:0.65rem;letter-spacing:0.2em;
                           text-transform:uppercase;color:#999;font-weight:600;text-align:center">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($commandes as $commande)
            @php
                $badges = [
                    'en_attente' => ['bg'=>'#fff8e1','color'=>'#8a6a00','border'=>'#f0c040','label'=>'En attente','icon'=>'bi-clock-fill'],
                    'validée' => ['bg'=>'#f3e5f5','color'=>'#6a1b9a','border'=>'#ce93d8','label'=>'Validée','icon'=>'bi-check-circle'],
                    'payee'      => ['bg'=>'#e3f2fd','color'=>'#0d47a1','border'=>'#90caf9','label'=>'Payée','icon'=>'bi-check-circle-fill'],
                    'expediee'   => ['bg'=>'#e8eaf6','color'=>'#283593','border'=>'#9fa8da','label'=>'Expédiée','icon'=>'bi-truck'],
                    'livree'     => ['bg'=>'#e8f5e9','color'=>'#1b5e20','border'=>'#a5d6a7','label'=>'Livrée','icon'=>'bi-check2-all'],
                    'annulee'    => ['bg'=>'#ffebee','color'=>'#b71c1c','border'=>'#ef9a9a','label'=>'Annulée','icon'=>'bi-x-circle-fill'],
                ];
                $badge = $badges[$commande->statut] ?? ['bg'=>'#f5f5f5','color'=>'#666','border'=>'#ddd','label'=>$commande->statut,'icon'=>'bi-question-circle'];
            @endphp
            <tr style="border-bottom:1px solid #f0e8d8;transition:background 0.15s"
                onmouseover="this.style.background='#faf5ec'"
                onmouseout="this.style.background='transparent'">

                {{-- Commande --}}
                <td style="padding:18px 20px">
                    <div style="display:flex;align-items:center;gap:12px">
                        <div style="width:40px;height:40px;background:var(--noir);
                                    display:flex;align-items:center;justify-content:center;
                                    flex-shrink:0">
                            <span style="color:var(--or);font-weight:700;font-size:0.72rem;
                                         letter-spacing:0.05em">#</span>
                        </div>
                        <div>
                            <div style="font-family:'Playfair Display',serif;font-size:1rem;
                                        font-weight:700;color:var(--noir)">
                                {{ $commande->numero }}
                            </div>
                            <div style="font-size:0.7rem;color:#bbb;letter-spacing:0.06em">
                                ID {{ $commande->id }}
                            </div>
                        </div>
                    </div>
                </td>

                {{-- Client --}}
                <td style="padding:18px 20px">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;background:#e8e0d0;border-radius:50%;
                                    display:flex;align-items:center;justify-content:center;
                                    font-family:'Playfair Display',serif;font-weight:700;
                                    color:var(--noir);font-size:0.9rem;flex-shrink:0">
                            {{ strtoupper(substr($commande->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;color:var(--noir);font-size:0.88rem">
                                {{ $commande->user->name }}
                            </div>
                            <div style="font-size:0.72rem;color:#999">
                                {{ $commande->user->email }}
                            </div>
                        </div>
                    </div>
                </td>

                {{-- Articles --}}
                <td style="padding:18px 20px;text-align:center">
                    <span style="background:#faf5ec;border:1px solid #e8e0d0;
                                 padding:6px 14px;font-size:0.82rem;font-weight:600;
                                 color:var(--noir)">
                        {{ $commande->items->count() }}
                    </span>
                </td>

                {{-- Total --}}
                <td style="padding:18px 20px;text-align:right;white-space:nowrap">
                    <span style="font-family:'Playfair Display',serif;font-size:1.1rem;
                                font-weight:700;color:var(--or)">
                        {{ number_format($commande->total, 0, ',', ' ') }} Ar
                    </span>
                </td>

                {{-- Statut --}}
                <td style="padding:18px 20px;text-align:center">
                    <span style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};
                                 border:1px solid {{ $badge['border'] }};font-size:0.7rem;
                                 padding:5px 12px;letter-spacing:0.08em;font-weight:600;
                                 display:inline-flex;align-items:center;gap:5px">
                        <i class="bi {{ $badge['icon'] }}" style="font-size:0.75rem"></i>
                        {{ $badge['label'] }}
                    </span>
                </td>

                {{-- Date --}}
                <td style="padding:18px 20px;text-align:center">
                    <div style="font-weight:600;color:var(--noir);font-size:0.85rem">
                        {{ $commande->created_at->format('d/m/Y') }}
                    </div>
                    <div style="font-size:0.72rem;color:#999">
                        {{ $commande->created_at->format('H:i') }}
                    </div>
                </td>

                {{-- Actions --}}
                <td style="padding:18px 20px;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;
                                gap:8px;flex-wrap:wrap">

                        {{-- Valider si en attente --}}
                        @if($commande->statut === 'en_attente')
                        <form method="POST"
                              action="{{ route('admin.commandes.statut', $commande) }}"
                              style="display:inline-block;margin:0">
                            @csrf @method('PUT')
                            <input type="hidden" name="statut" value="payee">
                            <button type="submit"
                                    style="background:#e8f5e9;color:#1b5e20;
                                           border:1px solid #a5d6a7;padding:7px 14px;
                                           font-size:0.7rem;letter-spacing:0.1em;
                                           text-transform:uppercase;cursor:pointer;
                                           font-family:'Raleway',sans-serif;font-weight:600;
                                           display:inline-flex;align-items:center;gap:6px;
                                           transition:0.2s"
                                    onmouseover="this.style.background='#1b5e20';this.style.color='#fff'"
                                    onmouseout="this.style.background='#e8f5e9';this.style.color='#1b5e20'">
                                <i class="bi bi-check-circle"></i> Valider
                            </button>
                        </form>
                        @endif

                        {{-- Changer statut --}}
                        <form method="POST"
                              action="{{ route('admin.commandes.statut', $commande) }}"
                              style="display:inline-block">
                            @csrf @method('PUT')
                            <div style="display:flex;gap:6px;align-items:center">
                                <select name="statut"
                                        style="border:1px solid #e8e0d0;background:#faf5ec;
                                               padding:7px 10px;font-size:0.75rem;
                                               font-family:'Raleway',sans-serif;color:var(--noir);
                                               outline:none;cursor:pointer;width:115px"
                                        onfocus="this.style.borderColor='var(--or)'"
                                        onblur="this.style.borderColor='#e8e0d0'">
                                    @foreach(['en_attente','payee','expediee','livree','annulee'] as $s)
                                        <option value="{{ $s }}"
                                            {{ $commande->statut === $s ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ',$s)) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                        style="background:var(--or);color:var(--noir);border:none;
                                               width:32px;height:32px;border-radius:50%;cursor:pointer;
                                               display:flex;align-items:center;justify-content:center;
                                               font-size:0.85rem;transition:0.2s;flex-shrink:0"
                                        onmouseover="this.style.background='#b8942f'"
                                        onmouseout="this.style.background='var(--or)'">
                                    <i class="bi bi-check-lg" style="color:var(--noir)"></i>
                                </button>
                            </div>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:60px;text-align:center">
                    <i class="bi bi-inbox" style="font-size:3rem;display:block;
                                                   color:#ddd;margin-bottom:16px"></i>
                    <div style="font-weight:600;color:#999;margin-bottom:6px">
                        Aucune commande pour le moment
                    </div>
                    <div style="font-size:0.82rem;color:#bbb">
                        Les commandes apparaîtront ici dès que les clients achèteront
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:24px;display:flex;justify-content:center">
    {{ $commandes->links() }}
</div>

<style>
.pagination .page-link {
    color: var(--noir);
    border-color: #e8e0d0;
    padding: 8px 16px;
    margin: 0 2px;
    border-radius: 0;
    font-weight: 500;
    font-size: 0.78rem;
    letter-spacing: 0.08em;
    transition: all 0.2s;
}
.pagination .page-link:hover {
    background: var(--or);
    border-color: var(--or);
    color: var(--noir);
}
.pagination .page-item.active .page-link {
    background: var(--noir);
    border-color: var(--noir);
    color: var(--or);
    font-weight: 700;
}
</style>

@endsection