<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Administration')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --or: #c9a84c; --noir: #1a1a1a; --noir2: #242424; --noir3: #2e2e2e; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f5f0e8; font-family: 'Raleway', sans-serif; color: var(--noir); }

        .topbar {
            background: var(--noir);
            padding: 0 32px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--or);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: var(--or);
            font-size: 1.4rem;
            text-decoration: none;
            letter-spacing: 0.08em;
        }
        .admin-badge {
            background: rgba(201,168,76,0.1);
            border: 1px solid rgba(201,168,76,0.3);
            color: var(--or);
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            padding: 4px 12px;
        }
        .btn-logout {
            background: none;
            border: 1px solid #333;
            color: #888;
            padding: 7px 16px;
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            font-family: 'Raleway', sans-serif;
            transition: 0.2s;
        }
        .btn-logout:hover { border-color: #c0392b; color: #c0392b; }

        .wrapper { display: flex; min-height: calc(100vh - 65px); }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--noir) 0%, #0a0a0a 100%);
            border-right: 2px solid rgba(201,168,76,0.2);
            padding: 32px 20px;
            position: sticky;
            top: 65px;
            height: calc(100vh - 65px);
            overflow-y: auto;
            flex-shrink: 0;
            box-shadow: 4px 0 20px rgba(0,0,0,0.3);
        }
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(201,168,76,0.3);
            border-radius: 3px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(201,168,76,0.5);
        }
        .s-title {
            font-size: 0.65rem;
            letter-spacing: 0.3em;
            color: var(--or);
            text-transform: uppercase;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(201,168,76,0.2);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .s-title::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--or);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(201,168,76,0.5);
        }
        .s-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #999;
            font-size: 0.85rem;
            padding: 12px 16px;
            text-decoration: none;
            letter-spacing: 0.04em;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 4px;
            position: relative;
            overflow: hidden;
            font-weight: 500;
        }
        .s-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, rgba(201,168,76,0.1) 0%, rgba(201,168,76,0.05) 100%);
            transition: width 0.3s ease;
        }
        .s-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .s-link:hover {
            color: #fff;
            background: rgba(201,168,76,0.15);
            transform: translateX(4px);
        }
        .s-link:hover::before {
            width: 100%;
        }
        .s-link:hover i {
            color: var(--or);
            transform: scale(1.1);
        }
        .s-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(201,168,76,0.2) 0%, rgba(201,168,76,0.1) 100%);
            border-left: 3px solid var(--or);
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(201,168,76,0.2);
        }
        .s-link.active i {
            color: var(--or);
        }
        .s-link.active::after {
            content: '';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            background: var(--or);
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(201,168,76,0.6);
        }

        .main { flex: 1; padding: 32px; min-width: 0; }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--noir);
            margin-bottom: 4px;
        }
        .page-sub {
            color: #999;
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .page-sub::after { content: ''; flex: 1; height: 1px; background: #e0d8c8; }

        .stat-card {
            background: #fff;
            border: 1px solid #e8e0d0;
            border-top: 3px solid var(--or);
            padding: 24px;
            text-align: center;
        }
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--or);
            display: block;
            margin-bottom: 4px;
        }
        .stat-label {
            color: #999;
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .btn-or {
            background: var(--noir);
            color: var(--or);
            border: 1px solid var(--or);
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 10px 20px;
            font-family: 'Raleway', sans-serif;
            font-weight: 600;
            transition: 0.2s;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-or:hover { background: var(--or); color: var(--noir); }
        .btn-outline-or {
            background: transparent;
            color: var(--noir);
            border: 1px solid #ccc;
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 7px 14px;
            font-family: 'Raleway', sans-serif;
            transition: 0.2s;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline-or:hover { border-color: var(--or); color: var(--or); }

        .card { background: #fff; border: 1px solid #e8e0d0; border-radius: 0; }
        .card-header {
            background: var(--noir);
            color: var(--or);
            font-size: 0.7rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 14px 20px;
            border: none;
        }
        .table { color: var(--noir); margin: 0; }
        .table thead th {
            background: #faf5ec;
            color: #999;
            font-size: 0.65rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            border: none;
            font-weight: 600;
            padding: 12px 16px;
        }
        .table td { border-color: #f0e8d8; padding: 12px 16px; vertical-align: middle; }
        .table tbody tr:hover { background: #faf5ec; }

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
        .form-check-input:checked { background-color: var(--or); border-color: var(--or); }

        .alert { border-radius:0; font-size:0.82rem; border:none; border-left:3px solid; }
        .alert-success { background:#f0faf0; border-color:#4caf50; color:#2a6a2a; }
        .alert-danger  { background:#faf0f0; border-color:#e57373; color:#6a2a2a; }

        .b-attente  { background:#fff8e1;color:#8a6a00;border:1px solid #f0c040;font-size:0.68rem;padding:3px 10px; }
        .b-payee    { background:#e3f2fd;color:#0d47a1;border:1px solid #90caf9;font-size:0.68rem;padding:3px 10px; }
        .b-expediee { background:#e8eaf6;color:#283593;border:1px solid #9fa8da;font-size:0.68rem;padding:3px 10px; }
        .b-livree   { background:#e8f5e9;color:#1b5e20;border:1px solid #a5d6a7;font-size:0.68rem;padding:3px 10px; }
        .b-annulee  { background:#ffebee;color:#b71c1c;border:1px solid #ef9a9a;font-size:0.68rem;padding:3px 10px; }
    </style>
</head>
<body>

{{-- TOPBAR --}}
<nav class="topbar">
    <a href="{{ route('admin.dashboard') }}" class="brand">Boutique Artisanale</a>
    <div class="d-flex align-items-center gap-3">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn-logout">
                <i class="bi bi-box-arrow-right me-1"></i>Déconnexion
            </button>
        </form>
    </div>
</nav>

<div class="wrapper">
    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="s-title">Navigation Principale</div>
        
        <a href="{{ route('admin.dashboard') }}"
           class="s-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Tableau de bord</span>
        </a>
        
        <a href="{{ route('admin.index') }}"
           class="s-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Gestion des produits</span>
        </a>
        
        <a href="{{ route('admin.create') }}"
           class="s-link {{ request()->routeIs('admin.create') ? 'active' : '' }}">
            <i class="bi bi-plus-square"></i>
            <span>Nouveau produit</span>
        </a>
        
        <a href="{{ route('admin.commandes') }}"
           class="s-link {{ request()->routeIs('admin.commandes') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Commandes</span>
        </a>
        
        <a href="{{ route('admin.clients.index') }}"
           class="s-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Clients</span>
        </a>
        
        <div style="height:1px;background:linear-gradient(90deg, transparent, rgba(201,168,76,0.3), transparent);margin:24px 0"></div>
        
        <div class="s-title">Actions Rapides</div>
        
        <a href="{{ route('accueil') }}" class="s-link" target="_blank" style="position:relative">
            <i class="bi bi-shop-window"></i>
            <span>Voir la boutique</span>
            <i class="bi bi-box-arrow-up-right" style="margin-left:auto;font-size:0.8rem;opacity:0.6"></i>
        </a>
        
                
        <div style="height:1px;background:linear-gradient(90deg, transparent, rgba(201,168,76,0.3), transparent);margin:24px 0"></div>
        
        <div class="s-title">Système</div>
        
        <a href="#" class="s-link" onclick="toggleTheme();return false;">
            <i class="bi bi-moon-stars"></i>
            <span>Thème sombre</span>
        </a>
        
        <a href="#" class="s-link" onclick="showHelp();return false;">
            <i class="bi bi-question-circle"></i>
            <span>Aide</span>
        </a>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('contenu')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleTheme() {
    document.body.classList.toggle('dark-theme');
    localStorage.setItem('adminTheme', document.body.classList.contains('dark-theme') ? 'dark' : 'light');
}

function showHelp() {
    alert('📚 Aide - Panel Administrateur\n\n' +
          '• Navigation: Utilisez le menu à gauche\n' +
          '• Dashboard: Vue d\'ensemble des statistiques\n' +
          '• Produits: Gérez votre catalogue\n' +
          '• Commandes: Suivez les ventes\n' +
          '• Clients: Consultez la clientèle\n\n' +
          'Pour plus d\'aide, contactez l\'administrateur.');
}

// Charger le thème sauvegardé
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('adminTheme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
    }
});

// Animation des liens au chargement
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('.s-link');
    links.forEach((link, index) => {
        link.style.opacity = '0';
        link.style.transform = 'translateX(-20px)';
        setTimeout(() => {
            link.style.transition = 'all 0.5s ease';
            link.style.opacity = '1';
            link.style.transform = 'translateX(0)';
        }, index * 50);
    });
});
</script>

<style>
/* Thème sombre */
.dark-theme {
    background: #0a0a0a !important;
    color: #fff !important;
}

.dark-theme .main {
    background: #0a0a0a !important;
}

.dark-theme .card {
    background: #1a1a1a !important;
    border-color: #333 !important;
    color: #fff !important;
}

.dark-theme .table {
    color: #fff !important;
}

.dark-theme .table thead th {
    background: #2a2a2a !important;
    color: #ccc !important;
}

.dark-theme .table td {
    border-color: #333 !important;
}

.dark-theme .form-control,
.dark-theme .form-select {
    background: #2a2a2a !important;
    border-color: #444 !important;
    color: #fff !important;
}

.dark-theme .alert-success {
    background: #1a3a1a !important;
    border-color: #4caf50 !important;
    color: #90ee90 !important;
}

.dark-theme .alert-danger {
    background: #3a1a1a !important;
    border-color: #e57373 !important;
    color: #ff9090 !important;
}
</style>
</body>
</html>
