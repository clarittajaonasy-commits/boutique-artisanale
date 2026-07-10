@extends('layouts.app')
@section('titre', 'Commande Confirmée')
@section('contenu')

<div class="text-center py-5">
    <div style="background:#fff;border:1px solid #e8e0d0;
                max-width:520px;margin:0 auto;padding:48px 40px">

        <div style="width:64px;height:64px;background:#e8f5e9;border:2px solid #a5d6a7;
                    border-radius:50%;display:flex;align-items:center;justify-content:center;
                    margin:0 auto 24px;font-size:1.8rem">
            ✓
        </div>

        <h3 style="font-family:'Playfair Display',serif;font-size:1.8rem;
                   color:var(--noir);letter-spacing:0.06em;margin-bottom:8px">
            Commande Confirmée !
        </h3>

        <p style="color:#999;font-size:0.82rem;letter-spacing:0.06em;margin-bottom:28px">
            Merci ! Votre commande a été validée avec succès.
        </p>

        <div style="border-top:1px solid #e8e0d0;border-bottom:1px solid #e8e0d0;
                    padding:24px 0;margin-bottom:28px">
            <div style="display:flex;justify-content:space-between;
                        align-items:center;margin-bottom:12px">
                <span style="color:#999;font-size:0.75rem;letter-spacing:0.12em;
                             text-transform:uppercase">Numéro</span>
                <span style="font-family:'Playfair Display',serif;
                             font-size:1rem;color:var(--noir);font-weight:600">
                    {{ $commande->numero }}
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;
                        align-items:center;margin-bottom:12px">
                <span style="color:#999;font-size:0.75rem;letter-spacing:0.12em;
                             text-transform:uppercase">Total</span>
                <span style="font-family:'Playfair Display',serif;
                             font-size:1.1rem;color:var(--or);font-weight:600">
                    {{ number_format($commande->total, 0, ',', ' ') }} Ar
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center">
                <span style="color:#999;font-size:0.75rem;letter-spacing:0.12em;
                             text-transform:uppercase">Statut</span>
                <span style="background:#fff8e1;color:#8a6a00;border:1px solid #f0c040;
                             font-size:0.72rem;padding:4px 12px;letter-spacing:0.1em">
                    En attente
                </span>
            </div>
        </div>

        <p style="color:#999;font-size:0.78rem;margin-bottom:24px">
            Nous traiterons votre commande dans les plus brefs délais.
        </p>

        <a href="{{ route('accueil') }}" class="btn-or"
           style="text-decoration:none;padding:12px 32px;display:inline-block">
            Retour à la boutique
        </a>
    </div>
</div>

@endsection