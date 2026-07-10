@extends('layouts.app')

@section('titre', 'Inscription')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg p-4 mt-4" style="border-radius:16px;background:linear-gradient(135deg, #fff 0%, #faf8f3 100%);border:1px solid #e8e0d0;transition:all 0.3s ease"
             onmouseover="this.style.boxShadow='0 12px 40px rgba(0,0,0,0.15)';this.style.transform='translateY(-2px)'"
             onmouseout="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.1)';this.style.transform='translateY(0)'">
            
            <h3 class="fw-bold text-center mb-4" style="color:var(--or);font-family:'Playfair Display',serif;font-size:1.8rem;letter-spacing:0.02em">
                <div style="display:inline-flex;align-items:center;gap:10px;background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:transparent;background-clip:text;-webkit-background-clip:text">
                    <i class="bi bi-person-plus" style="color:var(--or);font-size:1.5rem"></i>
                    Inscription
                </div>
            </h3>

            @if($errors->any())
                <div class="alert alert-danger" style="border-radius:12px;border-left:4px solid #e53e3e;background:#fee;font-size:0.9rem">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0 ms-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:var(--noir);font-size:0.9rem;letter-spacing:0.01em">
                        <i class="bi bi-person me-2" style="color:var(--or)"></i>
                        Nom complet
                    </label>
                    <input type="text" name="name"
                           class="form-control" required
                           value="{{ old('name') }}"
                           placeholder="Jean Rakoto"
                           style="border:2px solid #e8e0d0;border-radius:10px;padding:12px 16px;font-size:0.95rem;transition:all 0.3s ease;background:#faf8f3"
                           onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(201,168,76,0.1)'"
                           onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:var(--noir);font-size:0.9rem;letter-spacing:0.01em">
                        <i class="bi bi-envelope me-2" style="color:var(--or)"></i>
                        Email
                    </label>
                    <input type="email" name="email"
                           class="form-control" required
                           value="{{ old('email') }}"
                           placeholder="votre@email.com"
                           style="border:2px solid #e8e0d0;border-radius:10px;padding:12px 16px;font-size:0.95rem;transition:all 0.3s ease;background:#faf8f3"
                           onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(201,168,76,0.1)'"
                           onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color:var(--noir);font-size:0.9rem;letter-spacing:0.01em">
                        <i class="bi bi-lock me-2" style="color:var(--or)"></i>
                        Mot de passe
                    </label>
                    <input type="password" name="password"
                           class="form-control" required
                           placeholder="Minimum 8 caractères"
                           style="border:2px solid #e8e0d0;border-radius:10px;padding:12px 16px;font-size:0.95rem;transition:all 0.3s ease;background:#faf8f3"
                           onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(201,168,76,0.1)'"
                           onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold" style="color:var(--noir);font-size:0.9rem;letter-spacing:0.01em">
                        <i class="bi bi-lock-fill me-2" style="color:var(--or)"></i>
                        Confirmer le mot de passe
                    </label>
                    <input type="password" name="password_confirmation"
                           class="form-control" required
                           placeholder="Répétez le mot de passe"
                           style="border:2px solid #e8e0d0;border-radius:10px;padding:12px 16px;font-size:0.95rem;transition:all 0.3s ease;background:#faf8f3"
                           onfocus="this.style.borderColor='var(--or)';this.style.background='#fff';this.style.boxShadow='0 0 0 4px rgba(201,168,76,0.1)'"
                           onblur="this.style.borderColor='#e8e0d0';this.style.background='#faf8f3';this.style.boxShadow='none'">
                </div>
                <button type="submit" 
                        class="btn btn-violet w-100 btn-lg"
                        style="background:linear-gradient(135deg, var(--or) 0%, #b8942f 100%);color:#fff;border:none;border-radius:10px;font-weight:700;font-size:1.1rem;letter-spacing:0.02em;cursor:pointer;transition:all 0.3s ease;box-shadow:0 6px 20px rgba(201,168,76,0.3);position:relative;overflow:hidden;padding:14px"
                        onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(201,168,76,0.4)'"
                        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 6px 20px rgba(201,168,76,0.3)'">
                    <span style="position:relative;z-index:1;display:flex;align-items:center;justify-content:center;gap:8px">
                        <i class="bi bi-person-plus-fill"></i>
                        Créer mon compte
                    </span>
                    <div style="position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);transition:left 0.6s ease"
                         onmouseover="this.parentElement.style.left='100%'"
                         onmouseout="this.parentElement.style.left='-100%'"></div>
                </button>
            </form>

            <div class="text-center mt-3" style="padding-top:20px;border-top:1px solid #f0e8d8">
                <p class="mb-0" style="color:#666;font-size:0.9rem">
                    Déjà un compte ? 
                    <a href="{{ route('login') }}" 
                       style="color:var(--or);text-decoration:none;font-weight:600;transition:all 0.3s ease"
                       onmouseover="this.style.color='#b8942f';this.style.textDecoration='underline'"
                       onmouseout="this.style.color='var(--or)';this.style.textDecoration='none'">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
