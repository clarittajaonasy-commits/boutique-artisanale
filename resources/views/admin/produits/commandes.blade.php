@extends('layouts.app')
@section('titre', 'Admin — Commandes')
@section('contenu')

<h4 class="fw-bold mb-4" style="color:#8B2FC9">
    <i class="bi bi-list-check me-2"></i>Gestion des Commandes
</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table align-middle mb-0">
            <thead style="background:#f3e8ff">
                <tr>
                    <th>Numéro</th>
                    <th>Client</th>
                    <th>Produits</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $commande)
                @php
                    $couleurs = [
                        'en_attente' => 'warning',
                        'payee'      => 'info',
                        'expediee'   => 'primary',
                        'livree'     => 'success',
                        'annulee'    => 'danger',
                    ];
                @endphp
                <tr>
                    <td><strong>{{ $commande->numero }}</strong></td>
                    <td>
                        <div>{{ $commande->user->name }}</div>
                        <small class="text-muted">{{ $commande->user->email }}</small>
                    </td>
                    <td>
                        <small class="text-muted">
                            {{ $commande->items->count() }} article(s)
                        </small>
                    </td>
                    <td style="color:#8B2FC9;font-weight:700">
                        {{ number_format($commande->total, 0, ',', ' ') }} Ar
                    </td>
                    <td>
                        <span class="badge bg-{{ $couleurs[$commande->statut] ?? 'secondary' }}">
                            {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                        </span>
                    </td>
                    <td class="text-muted small">
                        {{ $commande->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <form method="POST"
                              action="{{ route('admin.commandes.statut', $commande) }}">
                            @csrf @method('PUT')
                            <div class="d-flex gap-2">
                                <select name="statut" class="form-select form-select-sm"
                                        style="width:130px">
                                    @foreach(['en_attente','payee','expediee','livree','annulee'] as $s)
                                        <option value="{{ $s }}"
                                            {{ $commande->statut === $s ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ',$s)) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-violet">
                                    <i class="bi bi-check"></i>
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Aucune commande pour le moment
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $commandes->links() }}</div>

@endsection
