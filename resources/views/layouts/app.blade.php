<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Boutique Artisanale')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --or: #c9a84c;
            --or-hover: #b8942f;
            --noir: #1a1a1a;
            --noir2: #242424;
            --noir3: #2e2e2e;
            --blanc: #f5f0e8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #f5f0e8;
            font-family: 'Raleway', sans-serif;
            color: var(--noir);
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
 }

        /* ── TOPBAR ── */
        .topbar {
          background: var(--noir);
          padding: 0 48px;
          height: 70px;
          display: flex;
          align-items: center;
          justify-content: space-between;
          position: sticky;
          top: 0;
          z-index: 1000;
          border-bottom: 2px solid var(--or);
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--or);
            text-decoration: none;
            letter-spacing: 0.1em;
            font-style: italic;
        }
        .topbar-nav {
            display: flex;
            align-items: center;
            gap: 32px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }
        .topbar-nav a {
            color: #ccc;
            text-decoration: none;
            font-size: 0.78rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 500;
            transition: color 0.2s;
        }
        .topbar-nav a:hover { color: var(--or); }

        .dropdown-menu {
            background: var(--noir) !important;
            border: 1px solid #333 !important;
            border-radius: 0 !important;
            min-width: 180px;
        }
        .dropdown-item {
            color: #888 !important;
            font-size: 0.78rem !important;
            letter-spacing: 0.1em !important;
            padding: 10px 20px !important;
            font-family: 'Raleway', sans-serif !important;
            text-transform: uppercase !important;
        }
        .dropdown-item:hover {
            background: rgba(201,168,76,0.08) !important;
            color: var(--or) !important;
        }
        .dropdown-toggle::after { border-top-color: #888; }

        /* User pill */
        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--noir2);
            border: 1px solid #333;
            padding: 6px 16px;
            border-radius: 30px;
        }
        .user-pill .name { color: var(--or); font-size: 0.78rem; letter-spacing: 0.08em; }
        .user-pill .role { color: #555; font-size: 0.62rem; letter-spacing: 0.12em; text-transform: uppercase; }

        /* ── HERO ── */
        .hero {
    background: var(--noir);
    padding: 40px 48px;
    text-align: center;
    border-bottom: 1px solid #2a2a2a;
    position: relative;
    overflow: hidden;
}
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23c9a84c' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero-title {
           font-family: 'Playfair Display', serif;
           font-size: 2rem;
           color: #fff;
           letter-spacing: 0.06em;
           margin-bottom: 8px;
           position: relative;
        }
        .hero-title span { color: var(--or); font-style: italic; }
        .hero-divider {  
           width: 40px;
           height: 1px;
           background: var(--or);
           margin: 10px auto; }
        .hero-sub {
          color: #666;
          font-size: 0.72rem;
          letter-spacing: 0.25em;
          text-transform: uppercase;
          position: relative;
        }

        /* ── MAIN ── */
        .main-content {
         width: 100%;
        max-width: 100%;
         margin: 0;
         padding: 0;
         padding: 40px 80px;
         flex: 1;

}

        /* ── PRODUCT CARDS ── */
        .product-card {
         background: #fff;
         border: 1px solid #e8e0d0;
         transition: 0.3s;
         overflow: hidden;
         display: flex;
         flex-direction: column;
}
        .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        border-color: var(--or);
        }
        .product-card img {
        height: 280px;
        object-fit: cover;
        width: 100%;
        transition: 0.4s;
        display: block;
        }
        .product-card:hover img { transform: scale(1.04); }
        .product-img-placeholder {
        height: 260px;
        background: #f0e8d8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        }
        .badge-or {
        display: inline-block;
        background: var(--noir);
        color: var(--or);
        font-size: 0.6rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        padding: 4px 10px;
        margin-bottom: 8px;
        }
        .product-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem;
        color: var(--noir);
        margin-bottom: 6px;
        }
        .product-desc {
        color: #999;
        font-size: 0.78rem;
        line-height: 1.6;
        margin-bottom: 16px;
        }
        .price {
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem;
        color: var(--or);
        }
        .btn-or {
        background: var(--noir);
        color: var(--or);
        border: 1px solid var(--or);
        font-size: 0.68rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        padding: 9px 18px;
        font-family: 'Raleway', sans-serif;
        font-weight: 600;
        transition: 0.2s;
        cursor: pointer;
        }
        .btn-or:hover { background: var(--or); color: var(--noir); }
        .btn-outline-or {
        background: transparent;
        color: var(--noir);
        border: 1px solid var(--noir);
        font-size: 0.68rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        padding: 9px 18px;
        font-family: 'Raleway', sans-serif;
        font-weight: 600;
        transition: 0.2s;
        cursor: pointer;
        }
        .btn-outline-or:hover { background: var(--noir); color: var(--or); }

        /* ── PAGE TITLES ── */
        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--noir);
            letter-spacing: 0.06em;
            margin-bottom: 4px;
        }
        .page-sub {
            color: #999;
            font-size: 0.72rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .page-sub::after {
          display: none;
        }

        /* ── ALERTS ── */
        .alert {
            border-radius: 0;
            font-size: 0.82rem;
            letter-spacing: 0.06em;
            border: none;
            border-left: 3px solid;
        }
        .alert-success { background: #f0faf0; border-color: #4caf50; color: #2a6a2a; }
        .alert-danger  { background: #faf0f0; border-color: #e57373; color: #6a2a2a; }

        /* ── TABLES ── */
        .table { color: var(--noir); }
        .table thead th {
            background: var(--noir);
            color: var(--or);
            font-size: 0.68rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            border: none;
            font-weight: 500;
            padding: 14px 16px;
        }
        .table td { border-color: #ede5d5; padding: 14px 16px; vertical-align: middle; }
        .table tbody tr:hover { background: #faf5ec; }

        /* ── FORMS ── */
        .form-control, .form-select {
            background: #fff;
            border: 1px solid #ddd5c5;
            color: var(--noir);
            border-radius: 0;
            font-family: 'Raleway', sans-serif;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--or);
            box-shadow: none;
            color: var(--noir);
        }
        .form-label {
            color: #666;
            font-size: 0.72rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 6px;
        }

        /* ── CARDS ── */
        .card {
            background: #fff;
            border: 1px solid #e8e0d0;
            border-radius: 0;
            color: var(--noir);
        }
        .card-header {
            background: var(--noir);
            border-bottom: none;
            color: var(--or);
            font-size: 0.72rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 14px 20px;
        }

        /* ── BADGES STATUT ── */
        .badge-attente  { background:#fff8e1;color:#8a6a00;border:1px solid #f0c040;font-size:0.7rem;padding:4px 10px;letter-spacing:0.08em; }
        .badge-payee    { background:#e3f2fd;color:#0d47a1;border:1px solid #90caf9;font-size:0.7rem;padding:4px 10px;letter-spacing:0.08em; }
        .badge-expediee { background:#e8eaf6;color:#283593;border:1px solid #9fa8da;font-size:0.7rem;padding:4px 10px;letter-spacing:0.08em; }
        .badge-livree   { background:#e8f5e9;color:#1b5e20;border:1px solid #a5d6a7;font-size:0.7rem;padding:4px 10px;letter-spacing:0.08em; }
        .badge-annulee  { background:#ffebee;color:#b71c1c;border:1px solid #ef9a9a;font-size:0.7rem;padding:4px 10px;letter-spacing:0.08em; }

        /* ── FOOTER ── */
        footer {
            background: var(--noir);
            border-top: 2px solid var(--or);
            color: #444;
            padding: 16px 48px;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-align: center;
        
        }
        footer span { color: var(--or); }
    </style>
</head>
<body>

{{-- ── TOPBAR ── --}}
<nav class="topbar">
    <a href="{{ route('accueil') }}" class="brand">Boutique Artisanale</a>

    <div class="topbar-nav">
        <a href="{{ route('accueil') }}">Accueil</a>

        {{-- Dropdown catégories --}}
        <div class="dropdown">
            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                Catégories
            </a>
            <ul class="dropdown-menu">
                @foreach(\App\Models\Categorie::all() as $cat)
                <li>
                    <a class="dropdown-item"
                       href="{{ route('produits.categorie', $cat) }}">
                        {{ $cat->nom }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

       @if(!Auth::check() || Auth::user()->role !== 'admin')
      <a href="{{ route('panier.index') }}">
      <i class="bi bi-cart3"></i> Panier
      </a>
      @endif

       @auth
@if(Auth::user()->role !== 'admin')
<a href="{{ route('commandes.index') }}">Mes Commandes</a>
@endif

@if(Auth::user()->role === 'admin')
<a href="{{ route('admin.dashboard') }}" style="color:var(--or)">
    <i class="bi bi-speedometer2"></i> Admin
</a>
@endif

<form method="POST" action="{{ route('logout') }}" class="d-inline">
    @csrf
    <button style="background:none;border:none;color:#ccc;font-size:0.78rem;
                   letter-spacing:0.15em;text-transform:uppercase;font-weight:500;
                   cursor:pointer;font-family:'Raleway',sans-serif;transition:color 0.2s"
            onmouseover="this.style.color='var(--or)'"
            onmouseout="this.style.color='#ccc'">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </button>
</form>
@endauth
    </div>

   <div class="d-flex align-items-center gap-3">
        @auth
        <div class="user-pill">
            <i class="bi bi-person-circle" style="color:var(--or)"></i>
            <div>
                <div class="name">{{ Auth::user()->name }}</div>
                <div class="role">{{ Auth::user()->role }}</div>
            </div>
        </div>
        @else
        <a href="{{ route('admin.login') }}"
           style="color:#ccc;text-decoration:none;font-size:0.78rem;
                  letter-spacing:0.15em;text-transform:uppercase;font-weight:500;
                  border:1px solid #333;padding:8px 20px;transition:0.2s"
           onmouseover="this.style.borderColor='var(--or)';this.style.color='var(--or)'"
           onmouseout="this.style.borderColor='#333';this.style.color='#ccc'">
            <i class="bi bi-person me-1"></i> Connexion
        </a>
        @endauth
    </div>
</nav>

{{-- ── HERO ── --}}
@if(request()->routeIs('accueil') || request()->routeIs('produits.index'))
<div class="hero">
    <h1 class="hero-title">L'Art <span>Malgache</span> à votre portée</h1>
    <div class="hero-divider"></div>
    <p class="hero-sub">Artisanat authentique — Madagascar</p>
</div>
@endif

{{-- ── MAIN ── --}}
<div class="main-content">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('contenu')
</div>

{{-- ── FOOTER ── --}}
<footer>
    © {{ date('Y') }} <span>Boutique Artisanale</span> Madagascar — Tous droits réservés
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>