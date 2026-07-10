@extends('admin.layout')
@section('titre', 'Modifier — ' . $user->name)
@section('contenu')

{{-- Header Premium --}}
<div style="margin-bottom:32px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:8px">
                <a href="{{ route('admin.clients.index') }}"
                   style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);color:#666;text-decoration:none;padding:10px 16px;border-radius:12px;font-size:0.75rem;font-weight:600;letter-spacing:0.05em;display:inline-flex;align-items:center;gap:6px;transition:all 0.3s ease;border:1px solid #dee2e6;box-shadow:0 2px 8px rgba(0,0,0,0.05)"
                   onmouseover="this.style.background='linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)';this.style.transform='translateY(-1px)'"
                   onmouseout="this.style.background='linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%)';this.style.transform='translateY(0)'">
                    <i class="bi bi-arrow-left" style="font-size:0.8rem"></i>
                    Retour
                </a>
                <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 25px rgba(201,168,76,0.3)">
                    <i class="bi bi-person-gear" style="color:#fff;font-size:1.5rem"></i>
                </div>
                <div>
                    <h1 style="font-family:'Playfair Display',serif;font-size:2.5rem;color:var(--text-color);margin:0;font-weight:700">
                        Modifier le client
                    </h1>
                    <p style="color:var(--text-muted);font-size:1rem;letter-spacing:0.02em;margin:0">
                        {{ $user->name }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Formulaire centré et stylisé --}}
<div style="display:flex;justify-content:center;padding:0 20px">
    <div style="width:100%;max-width:600px">
        <div style="background:#fff;border-radius:20px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.08);overflow:hidden">
            
            {{-- En-tête du formulaire --}}
            <div style="background:linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);padding:24px 32px">
                <div style="display:flex;align-items:center;gap:16px">
                    <div style="background:var(--or);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(201,168,76,0.3)">
                        <i class="bi bi-pencil-square" style="color:var(--noir);font-size:1.2rem"></i>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1.3rem;font-weight:600;margin:0">Informations du client</h3>
                        <p style="color:#ccc;font-size:0.85rem;margin:0">Modifiez les données ci-dessous</p>
                    </div>
                </div>
            </div>

            {{-- Contenu du formulaire --}}
            <div style="padding:40px 32px">
                @if($errors->any())
                    <div style="background:linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);border:1px solid #ef9a9a;border-radius:12px;padding:20px;margin-bottom:32px;box-shadow:0 4px 15px rgba(231,76,60,0.1)">
                        <div style="display:flex;align-items:center;gap:12px">
                            <div style="background:#e74c3c;width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <i class="bi bi-exclamation-triangle-fill" style="color:#fff;font-size:1.2rem"></i>
                            </div>
                            <div>
                                <h4 style="color:#c0392b;margin:0 0 8px 0;font-size:1rem;font-weight:600">Erreurs de validation</h4>
                                <ul style="margin:0;padding-left:20px;color:#c0392b;font-size:0.9rem">
                                    @foreach($errors->all() as $error)
                                        <li style="margin-bottom:4px">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.clients.update', $user) }}">
                    @csrf @method('PUT')

                    <div style="margin-bottom:28px">
                        <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:8px;font-size:0.95rem;letter-spacing:0.02em">
                            <i class="bi bi-person" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                            Nom complet
                        </label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $user->name) }}" 
                               required
                               style="width:100%;padding:14px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3"
                               onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(201,168,76,0.1)'"
                               onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                    </div>

                    <div style="margin-bottom:36px">
                        <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:8px;font-size:0.95rem;letter-spacing:0.02em">
                            <i class="bi bi-envelope" style="color:var(--or);margin-right:6px;font-size:0.9rem"></i>
                            Email
                        </label>
                        <input type="email" 
                               name="email" 
                               value="{{ old('email', $user->email) }}" 
                               required
                               style="width:100%;padding:14px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3"
                               onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(201,168,76,0.1)'"
                               onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                    </div>

                    <div style="display:flex;gap:12px;justify-content:flex-end">
                        <a href="{{ route('admin.clients.index') }}"
                           style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);color:#666;text-decoration:none;padding:12px 24px;border-radius:12px;font-weight:600;font-size:0.9rem;transition:all 0.3s ease;border:1px solid #dee2e6;box-shadow:0 2px 8px rgba(0,0,0,0.05);display:inline-flex;align-items:center;gap:6px"
                           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)'"
                           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">
                            <i class="bi bi-x-circle" style="font-size:0.9rem"></i>
                            Annuler
                        </a>
                        <button type="submit"
                                style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;border:none;padding:12px 32px;border-radius:12px;font-weight:600;font-size:0.9rem;cursor:pointer;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(201,168,76,0.3);display:inline-flex;align-items:center;gap:8px"
                                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(201,168,76,0.4)'"
                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.3)'">
                            <i class="bi bi-check-circle" style="font-size:1rem"></i>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
