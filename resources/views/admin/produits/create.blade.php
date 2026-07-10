@extends('admin.layout')
@section('titre', 'Ajouter un produit')
@section('contenu')

<div style="margin-bottom:32px">
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
        <a href="{{ route('admin.index') }}"
           style="color:#666;text-decoration:none;font-size:0.85rem;
                  letter-spacing:0.08em;text-transform:uppercase;
                  display:inline-flex;align-items:center;gap:8px;padding:8px 16px;
                  background:#f8f8f8;border-radius:8px;transition:all 0.3s;"
           onmouseover="this.style.background='#f0f0f0';this.style.transform='translateY(-1px)'"
           onmouseout="this.style.background='#f8f8f8';this.style.transform='translateY(0)'">
            <i class="bi bi-arrow-left"></i> Retour aux produits
        </a>
    </div>
    <div style="display:flex;align-items:center;gap:16px">
        <div style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(201,168,76,0.3)">
            <i class="bi bi-plus-square" style="color:#fff;font-size:1.3rem"></i>
        </div>
        <div>
            <h2 style="font-size:2.2rem;color:var(--text-color);font-weight:700;margin:0;font-family:'Playfair Display',serif">
                Ajouter un produit
            </h2>
            <p style="color:var(--text-muted);font-size:1rem;letter-spacing:0.02em;margin:0">
                Créer un nouveau produit pour votre catalogue
            </p>
        </div>
    </div>
</div>

@if($errors->any())
    <div style="background:linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);border:2px solid #ef9a9a;border-radius:12px;padding:20px 24px;margin-bottom:32px;box-shadow:0 4px 15px rgba(231,76,60,0.15);position:relative">
        <div style="display:flex;align-items:start;gap:12px">
            <div style="background:#e74c3c;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-exclamation-triangle-fill" style="color:#fff;font-size:1rem"></i>
            </div>
            <div style="flex:1">
                <h4 style="color:#c62828;font-size:1rem;font-weight:600;margin:0 0 8px 0">Erreurs de validation</h4>
                <ul style="margin:0;padding-left:16px;color:#d32f2f;font-size:0.9rem">
                    @foreach($errors->all() as $error)
                        <li style="margin-bottom:4px">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">

        {{-- Colonne gauche --}}
        <div style="background:#fff;border-radius:16px;border:1px solid #e8e0d0;padding:32px;box-shadow:0 8px 30px rgba(0,0,0,0.08);position:relative">
            <div style="background:linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);margin:-32px -32px 24px -32px;padding:20px 32px;border-radius:16px 16px 0 0">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="background:var(--or);width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(201,168,76,0.3)">
                        <i class="bi bi-pencil-square" style="color:#fff;font-size:1.1rem"></i>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1.1rem;font-weight:600;margin:0">Informations du produit</h3>
                        <p style="color:#ccc;font-size:0.8rem;margin:0">Détails principaux</p>
                    </div>
                </div>
            </div>

            {{-- Nom --}}
            <div style="margin-bottom:28px">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.75rem;letter-spacing:0.15em;
                              text-transform:uppercase;color:var(--noir);font-weight:600;
                              margin-bottom:12px">
                    <i class="bi bi-tag" style="color:var(--or);font-size:0.9rem"></i>
                    Nom du produit <span style="color:var(--or);margin-left:4px">*</span>
                </label>
                <div style="position:relative">
                    <input type="text" name="nom"
                           value="{{ old('nom') }}" required
                           placeholder="Ex: Collier en Céramique"
                           style="width:100%;border:2px solid #e8e0d0;background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);
                                  padding:14px 16px 14px 44px;font-size:0.95rem;
                                  font-family:'Raleway',sans-serif;color:var(--noir);
                                  outline:none;border-radius:8px;transition:all 0.3s ease;box-shadow:0 2px 8px rgba(0,0,0,0.05)"
                           onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.2)'"
                           onblur="this.style.borderColor='#e8e0d0';this.style.background='linear-gradient(135deg, #fff 0%, #faf8f3 100%)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">
                    <i class="bi bi-pencil" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#999;font-size:1rem"></i>
                </div>
            </div>

            {{-- Description --}}
            <div style="margin-bottom:28px">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.75rem;letter-spacing:0.15em;
                              text-transform:uppercase;color:var(--noir);font-weight:600;
                              margin-bottom:12px">
                    <i class="bi bi-file-text" style="color:var(--or);font-size:0.9rem"></i>
                    Description <span style="color:var(--or);margin-left:4px">*</span>
                </label>
                <textarea name="description" required rows="5"
                          placeholder="Décrivez votre produit en détail..."
                          style="width:100%;border:2px solid #e8e0d0;background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);
                                 padding:14px 16px;font-size:0.9rem;
                                 font-family:'Raleway',sans-serif;color:var(--noir);
                                 outline:none;resize:vertical;border-radius:8px;transition:all 0.3s ease;box-shadow:0 2px 8px rgba(0,0,0,0.05);line-height:1.5"
                          onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.2)'"
                          onblur="this.style.borderColor='#e8e0d0';this.style.background='linear-gradient(135deg, #fff 0%, #faf8f3 100%)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">{{ old('description') }}</textarea>
                <div style="text-align:right;margin-top:6px">
                    <span style="font-size:0.75rem;color:#666">Soyez précis pour mieux vendre votre produit</span>
                </div>
            </div>

            {{-- Prix & Stock --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:28px">
                <div>
                    <label style="display:flex;align-items:center;gap:8px;font-size:0.75rem;letter-spacing:0.15em;
                                  text-transform:uppercase;color:var(--noir);font-weight:600;
                                  margin-bottom:12px">
                        <i class="bi bi-currency-dollar" style="color:var(--or);font-size:0.9rem"></i>
                        Prix (Ar) <span style="color:var(--or);margin-left:4px">*</span>
                    </label>
                    <div style="position:relative">
                        <input type="number" name="prix"
                               value="{{ old('prix') }}" required min="0"
                               placeholder="25000"
                               style="width:100%;border:2px solid #e8e0d0;background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);
                                      padding:14px 16px 14px 44px;font-size:0.95rem;
                                      font-family:'Raleway',sans-serif;color:var(--noir);
                                      outline:none;border-radius:8px;transition:all 0.3s ease;box-shadow:0 2px 8px rgba(0,0,0,0.05)"
                               onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.2)'"
                               onblur="this.style.borderColor='#e8e0d0';this.style.background='linear-gradient(135deg, #fff 0%, #faf8f3 100%)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">
                        <span style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--or);font-weight:700;font-size:0.9rem">Ar</span>
                    </div>
                </div>
                <div>
                    <label style="display:flex;align-items:center;gap:8px;font-size:0.75rem;letter-spacing:0.15em;
                                  text-transform:uppercase;color:var(--noir);font-weight:600;
                                  margin-bottom:12px">
                        <i class="bi bi-archive" style="color:var(--or);font-size:0.9rem"></i>
                        Stock <span style="color:var(--or);margin-left:4px">*</span>
                    </label>
                    <div style="position:relative">
                        <input type="number" name="stock"
                               value="{{ old('stock', 0) }}" required min="0"
                               placeholder="10"
                               style="width:100%;border:2px solid #e8e0d0;background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);
                                      padding:14px 16px 14px 44px;font-size:0.95rem;
                                      font-family:'Raleway',sans-serif;color:var(--noir);
                                      outline:none;border-radius:8px;transition:all 0.3s ease;box-shadow:0 2px 8px rgba(0,0,0,0.05)"
                               onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.2)'"
                               onblur="this.style.borderColor='#e8e0d0';this.style.background='linear-gradient(135deg, #fff 0%, #faf8f3 100%)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">
                        <i class="bi bi-box" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#999;font-size:1rem"></i>
                    </div>
                </div>
            </div>

            {{-- Catégorie --}}
            <div style="margin-bottom:28px">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.75rem;letter-spacing:0.15em;
                              text-transform:uppercase;color:var(--noir);font-weight:600;
                              margin-bottom:12px">
                    <i class="bi bi-folder" style="color:var(--or);font-size:0.9rem"></i>
                    Catégorie <span style="color:var(--or);margin-left:4px">*</span>
                </label>
                <div style="position:relative">
                    <select name="categorie_id" required
                            style="width:100%;border:2px solid #e8e0d0;background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);
                                   padding:14px 16px 14px 44px;font-size:0.9rem;
                                   font-family:'Raleway',sans-serif;color:var(--noir);
                                   outline:none;border-radius:8px;transition:all 0.3s ease;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.05);appearance:none"
                            onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.2)'"
                            onblur="this.style.borderColor='#e8e0d0';this.style.background='linear-gradient(135deg, #fff 0%, #faf8f3 100%)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nom }}
                            </option>
                        @endforeach
                    </select>
                    <i class="bi bi-folder" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#999;font-size:1rem"></i>
                    <i class="bi bi-chevron-down" style="position:absolute;right:16px;top:50%;transform:translateY(-50%);color:#999;font-size:0.9rem;pointer-events:none"></i>
                </div>
            </div>

            {{-- Disponibilité --}}
            <div style="background:linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);border:2px solid #e8e0d0;border-radius:12px;padding:20px;position:relative">
                <label style="display:flex;align-items:center;gap:16px;cursor:pointer"
                       for="dispo">
                    <div style="position:relative">
                        <input type="checkbox" name="est_disponible" id="dispo"
                               {{ old('est_disponible', true) ? 'checked' : '' }}
                               style="width:24px;height:24px;accent-color:var(--or);cursor:pointer;opacity:0;position:absolute;z-index:2">
                        <div id="checkbox-custom" style="width:24px;height:24px;border:2px solid #ddd;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:all 0.3s ease;background:#fff">
                            <i class="bi bi-check" style="color:var(--or);font-size:1rem;opacity:0;transition:opacity 0.3s ease"></i>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:0.95rem;font-weight:600;color:var(--noir);margin-bottom:4px">
                            Produit disponible à la vente
                        </div>
                        <div style="font-size:0.8rem;color:#666">
                            Cochez pour rendre ce produit visible dans la boutique
                        </div>
                    </div>
                </label>
            </div>
        </div>

        {{-- Colonne droite --}}
        <div style="background:#fff;border-radius:16px;border:1px solid #e8e0d0;padding:32px;box-shadow:0 8px 30px rgba(0,0,0,0.08);position:relative">
            <div style="background:linear-gradient(135deg, var(--noir) 0%, #2a2a2a 100%);margin:-32px -32px 24px -32px;padding:20px 32px;border-radius:16px 16px 0 0">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="background:var(--or);width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(201,168,76,0.3)">
                        <i class="bi bi-image" style="color:#fff;font-size:1.1rem"></i>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1.1rem;font-weight:600;margin:0">Image du produit</h3>
                        <p style="color:#ccc;font-size:0.8rem;margin:0">Photo principale</p>
                    </div>
                </div>
            </div>
            <label style="display:block;font-size:0.68rem;letter-spacing:0.2em;
                          text-transform:uppercase;color:var(--noir);font-weight:600;
                          margin-bottom:16px">
                Image du produit
            </label>

            <div id="drop-zone"
                 style="border:3px dashed #c9a84c;padding:48px 24px;
                        text-align:center;cursor:pointer;transition:all 0.3s ease;
                        background:linear-gradient(135deg, #faf8f3 0%, #f5f0e8 100%);border-radius:12px;position:relative"
                 onclick="document.getElementById('image-input').click()"
                 onmouseover="this.style.background='linear-gradient(135deg, #f5ead0 0%, #f0e8d8 100%)';this.style.borderColor='#b8942f'"
                 onmouseout="this.style.background='linear-gradient(135deg, #faf8f3 0%, #f5f0e8 100%)';this.style.borderColor='#c9a84c'"
                 ondragover="event.preventDefault();this.style.background='linear-gradient(135deg, #f5ead0 0%, #f0e8d8 100%)';this.style.borderColor='#b8942f'"
                 ondragleave="this.style.background='linear-gradient(135deg, #faf8f3 0%, #f5f0e8 100%)';this.style.borderColor='#c9a84c'"
                 ondrop="handleDrop(event)">
                <div style="font-size:3.5rem;margin-bottom:16px;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.1)">📷</div>
                <p style="color:var(--or);font-size:0.85rem;letter-spacing:0.12em;
                          text-transform:uppercase;margin-bottom:8px;font-weight:600">
                    Cliquez ou glissez une image
                </p>
                <p style="color:#666;font-size:0.8rem;margin-bottom:4px">
                    Formats : JPG, PNG, WEBP
                </p>
                <p style="color:#999;font-size:0.75rem">
                    Taille maximale : 2MB
                </p>
            </div>

            <input type="file" name="image" id="image-input"
                   accept="image/*" style="display:none"
                   onchange="previewImage(this)">

            <div id="preview-container" style="display:none;margin-top:20px;position:relative">
                <div style="background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:2px solid #e8e0d0;border-radius:12px;padding:16px;box-shadow:0 4px 15px rgba(0,0,0,0.08)">
                    <img id="preview-img"
                         style="width:100%;max-height:300px;object-fit:contain;border-radius:8px">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
                        <div style="font-size:0.85rem;color:#666">
                            <i class="bi bi-check-circle-fill" style="color:#2ecc71;margin-right:6px"></i>
                            Image prête
                        </div>
                        <button type="button" onclick="removeImage()"
                                style="background:linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);color:#fff;
                                       border:none;padding:8px 16px;border-radius:8px;font-size:0.8rem;cursor:pointer;
                                       font-weight:600;transition:all 0.3s ease;display:flex;align-items:center;gap:6px"
                                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px rgba(231,76,60,0.3)'"
                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                            <i class="bi bi-trash"></i>
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bouton submit --}}
    <div style="margin-top:32px;display:flex;justify-content:center;gap:16px">
        <a href="{{ route('admin.index') }}" 
           style="background:linear-gradient(135deg, #6c757d 0%, #495057 100%);color:#fff;text-decoration:none;padding:14px 32px;border-radius:12px;font-weight:600;font-size:0.9rem;letter-spacing:0.02em;display:inline-flex;align-items:center;gap:8px;box-shadow:0 4px 15px rgba(108,117,125,0.3);transition:all 0.3s ease;border:none"
           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(108,117,125,0.4)'"
           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(108,117,125,0.3)'">
            <i class="bi bi-x-circle"></i>
            Annuler
        </a>
        <button type="submit"
                style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;border:none;padding:14px 40px;border-radius:12px;font-weight:600;font-size:0.9rem;letter-spacing:0.02em;cursor:pointer;box-shadow:0 4px 15px rgba(201,168,76,0.3);transition:all 0.3s ease;display:inline-flex;align-items:center;gap:8px"
                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(201,168,76,0.4)'"
                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(201,168,76,0.3)'">
            <i class="bi bi-check-circle"></i>
            Enregistrer le produit
        </button>
    </div>

</form>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-container').style.display = 'block';
            document.getElementById('drop-zone').style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.getElementById('image-input').value = '';
    document.getElementById('preview-container').style.display = 'none';
    document.getElementById('drop-zone').style.display = 'block';
}

function handleDrop(event) {
    event.preventDefault();
    const file = event.dataTransfer.files[0];
    const input = document.getElementById('image-input');
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    input.files = dataTransfer.files;
    previewImage(input);
}

// Gestion du checkbox personnalisé
document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('dispo');
    const custom = document.getElementById('checkbox-custom');
    const icon = custom.querySelector('i');
    
    function updateCheckbox() {
        if (checkbox.checked) {
            custom.style.background = 'var(--or)';
            custom.style.borderColor = 'var(--or)';
            icon.style.opacity = '1';
        } else {
            custom.style.background = '#fff';
            custom.style.borderColor = '#ddd';
            icon.style.opacity = '0';
        }
    }
    
    checkbox.addEventListener('change', updateCheckbox);
    updateCheckbox(); // Initial state
});
</script>

@endsection