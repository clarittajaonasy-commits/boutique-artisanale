@extends('admin.layout')
@section('titre', 'Modifier — ' . $produit->nom)
@section('contenu')

{{-- Header Premium --}}
<div style="margin-bottom:32px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:8px">
                <a href="{{ route('admin.index') }}"
                   style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);color:#666;text-decoration:none;padding:10px 16px;border-radius:12px;font-size:0.75rem;font-weight:600;letter-spacing:0.05em;display:inline-flex;align-items:center;gap:6px;transition:all 0.3s ease;border:1px solid #dee2e6;box-shadow:0 2px 8px rgba(0,0,0,0.05)"
                   onmouseover="this.style.background='linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%)';this.style.transform='translateY(-1px)'"
                   onmouseout="this.style.background='linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%)';this.style.transform='translateY(0)'">
                    <i class="bi bi-arrow-left" style="font-size:0.8rem"></i>
                    Retour
                </a>
                <div style="background:linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 25px rgba(46,204,113,0.3)">
                    <i class="bi bi-pencil-square" style="color:#fff;font-size:1.5rem"></i>
                </div>
                <div>
                    <h1 style="font-family:'Playfair Display',serif;font-size:2.5rem;color:var(--noir);margin:0;font-weight:700">
                        Modifier le produit
                    </h1>
                    <p style="color:#666;font-size:1rem;letter-spacing:0.02em;margin:0">
                        {{ $produit->nom }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Formulaire centré et stylisé --}}
<div style="display:flex;justify-content:center;padding:0 20px">
    <div style="width:100%;max-width:800px">
        <div style="background:#fff;border-radius:20px;border:1px solid #e8e0d0;box-shadow:0 8px 30px rgba(0,0,0,0.08);overflow:hidden">
            
            {{-- En-tête du formulaire --}}
            <div style="background:linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);padding:24px 32px">
                <div style="display:flex;align-items:center;gap:16px">
                    <div style="background:rgba(255,255,255,0.2);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(255,255,255,0.2)">
                        <i class="bi bi-box-seam" style="color:#fff;font-size:1.2rem"></i>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1.3rem;font-weight:600;margin:0">Informations du produit</h3>
                        <p style="color:rgba(255,255,255,0.9);font-size:0.85rem;margin:0">Modifiez les données ci-dessous</p>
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

                <form method="POST" action="{{ route('admin.update', $produit) }}"
                      enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div style="margin-bottom:28px">
                        <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:8px;font-size:0.95rem;letter-spacing:0.02em">
                            <i class="bi bi-tag" style="color:#2ecc71;margin-right:6px;font-size:0.9rem"></i>
                            Nom du produit
                        </label>
                        <input type="text" 
                               name="nom" 
                               value="{{ old('nom', $produit->nom) }}" 
                               required
                               style="width:100%;padding:14px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3"
                               onfocus="this.style.borderColor='#2ecc71';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(46,204,113,0.1)'"
                               onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                    </div>

                    <div style="margin-bottom:28px">
                        <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:8px;font-size:0.95rem;letter-spacing:0.02em">
                            <i class="bi bi-text-paragraph" style="color:#2ecc71;margin-right:6px;font-size:0.9rem"></i>
                            Description
                        </label>
                        <textarea name="description" 
                                  rows="4" 
                                  required
                                  style="width:100%;padding:14px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3;resize:vertical"
                                  onfocus="this.style.borderColor='#2ecc71';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(46,204,113,0.1)'"
                                  onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">{{ old('description', $produit->description) }}</textarea>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:28px">
                        <div>
                            <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:8px;font-size:0.95rem;letter-spacing:0.02em">
                                <i class="bi bi-currency-dollar" style="color:#2ecc71;margin-right:6px;font-size:0.9rem"></i>
                                Prix (Ar)
                            </label>
                            <input type="number" 
                                   name="prix" 
                                   value="{{ old('prix', $produit->prix) }}" 
                                   required min="0"
                                   style="width:100%;padding:14px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3"
                                   onfocus="this.style.borderColor='#2ecc71';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(46,204,113,0.1)'"
                                   onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:8px;font-size:0.95rem;letter-spacing:0.02em">
                                <i class="bi bi-archive" style="color:#2ecc71;margin-right:6px;font-size:0.9rem"></i>
                                Stock
                            </label>
                            <input type="number" 
                                   name="stock" 
                                   value="{{ old('stock', $produit->stock) }}" 
                                   required min="0"
                                   style="width:100%;padding:14px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3"
                                   onfocus="this.style.borderColor='#2ecc71';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(46,204,113,0.1)'"
                                   onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                        </div>
                    </div>

                    <div style="margin-bottom:28px">
                        <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:8px;font-size:0.95rem;letter-spacing:0.02em">
                            <i class="bi bi-folder" style="color:#2ecc71;margin-right:6px;font-size:0.9rem"></i>
                            Catégorie
                        </label>
                        <select name="categorie_id" 
                                required
                                style="width:100%;padding:14px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3;cursor:pointer"
                                onfocus="this.style.borderColor='#2ecc71';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(46,204,113,0.1)'"
                                onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $produit->categorie_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom:32px">
                        <label style="display:block;font-weight:600;color:var(--noir);margin-bottom:12px;font-size:0.95rem;letter-spacing:0.02em">
                            <i class="bi bi-image" style="color:#2ecc71;margin-right:6px;font-size:0.9rem"></i>
                            Image du produit
                        </label>
                        @if($produit->image)
                            <div style="margin-bottom:16px">
                                <div style="display:flex;align-items:center;gap:12px;padding:16px;background:#faf8f3;border-radius:12px;border:1px solid #e8e0d0">
                                    <img src="{{ asset('storage/'.$produit->image) }}"
                                         style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:2px solid #e8e0d0">
                                    <div>
                                        <div style="font-weight:600;color:var(--noir);margin-bottom:4px">Image actuelle</div>
                                        <div style="font-size:0.8rem;color:#666">Cliquez pour changer ou laissez vide pour garder</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <input type="file" 
                               name="image" 
                               accept="image/*"
                               style="width:100%;padding:12px 16px;border:2px solid #e8e0d0;border-radius:12px;font-size:0.9rem;font-family:inherit;transition:all 0.3s ease;background:#faf8f3;cursor:pointer"
                               onfocus="this.style.borderColor='#2ecc71';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(46,204,113,0.1)'"
                               onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                        <div style="font-size:0.8rem;color:#666;margin-top:6px;font-style:italic">
                            Formats acceptés : JPG, PNG, GIF. Taille max : 2MB
                        </div>
                    </div>

                    <div style="margin-bottom:36px">
                        <label style="display:flex;align-items:center;gap:12px;cursor:pointer;padding:16px;background:#faf8f3;border-radius:12px;border:2px solid #e8e0d0;transition:all 0.3s ease"
                               onmouseover="this.style.borderColor='#2ecc71';this.style.background='#fff'"
                               onmouseout="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3'">
                            <input type="checkbox" 
                                   name="est_disponible"
                                   {{ $produit->est_disponible ? 'checked' : '' }}
                                   style="width:20px;height:20px;cursor:pointer">
                            <div>
                                <div style="font-weight:600;color:var(--noir);font-size:0.95rem">Produit disponible à la vente</div>
                                <div style="font-size:0.8rem;color:#666">Cochez cette case pour rendre le produit visible dans la boutique</div>
                            </div>
                        </label>
                    </div>

                    <div style="display:flex;gap:12px;justify-content:flex-end">
                        <a href="{{ route('admin.index') }}"
                           style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);color:#666;text-decoration:none;padding:12px 24px;border-radius:12px;font-weight:600;font-size:0.9rem;transition:all 0.3s ease;border:1px solid #dee2e6;box-shadow:0 2px 8px rgba(0,0,0,0.05);display:inline-flex;align-items:center;gap:6px"
                           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)'"
                           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">
                            <i class="bi bi-x-circle" style="font-size:0.9rem"></i>
                            Annuler
                        </a>
                        <button type="submit"
                                style="background:linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);color:#fff;border:none;padding:12px 32px;border-radius:12px;font-weight:600;font-size:0.9rem;cursor:pointer;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(46,204,113,0.3);display:inline-flex;align-items:center;gap:8px"
                                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(46,204,113,0.4)'"
                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(46,204,113,0.3)'">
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