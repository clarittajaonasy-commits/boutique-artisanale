<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration — Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --or: #c9a84c; --noir: #1a1a1a; --noir2: #242424; --noir3: #2e2e2e; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--noir);
            font-family: 'Raleway', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: var(--noir2);
            border: 1px solid #2a2a2a;
            border-top: 3px solid var(--or);
            padding: 48px;
            width: 100%;
            max-width: 420px;
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 1.6rem;
            color: var(--or);
            text-align: center;
            display: block;
            margin-bottom: 8px;
        }
        .subtitle {
            text-align: center;
            color: #444;
            font-size: 0.7rem;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            margin-bottom: 36px;
        }
        .divider {
            width: 40px;
            height: 1px;
            background: var(--or);
            margin: 0 auto 32px;
        }
        .form-label {
            color: #666;
            font-size: 0.68rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .form-control {
            background: var(--noir3);
            border: 1px solid #333;
            color: #e8e8e8;
            border-radius: 0;
            padding: 12px 14px;
            font-family: 'Raleway', sans-serif;
            font-size: 0.88rem;
        }
        .form-control:focus {
            background: var(--noir3);
            border-color: var(--or);
            color: #e8e8e8;
            box-shadow: none;
        }
        .form-control::placeholder { color: #444; }
        .btn-login {
            width: 100%;
            background: var(--or);
            color: var(--noir);
            border: none;
            padding: 13px;
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-weight: 600;
            font-family: 'Raleway', sans-serif;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover { background: #b8942f; }
        .alert-danger {
            background: #1a0a0a;
            border: none;
            border-left: 3px solid #e57373;
            color: #e57373;
            border-radius: 0;
            font-size: 0.8rem;
            padding: 12px 16px;
            margin-bottom: 24px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 24px;
            color: #444;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--or); }
        .lock-icon {
            text-align: center;
            margin-bottom: 24px;
        }
        .lock-icon i {
            font-size: 2rem;
            color: var(--or);
            opacity: 0.6;
        }
    </style>
</head>
<body>

<div class="login-box">
    <span class="brand">Boutique Artisanale</span>
    <div class="divider"></div>
    <div class="lock-icon">
        <i class="bi bi-shield-lock"></i>
    </div>
    <p class="subtitle">Espace Administrateur</p>

    @if($errors->any())
        <div class="alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('success'))
        <div style="background:#0a1a0a;border-left:3px solid #4caf50;
                    color:#4caf50;padding:12px 16px;font-size:0.8rem;margin-bottom:24px">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" required
                   placeholder="admin@boutique.mg">
        </div>
        <div class="mb-4">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control"
                   required placeholder="••••••••">
        </div>
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Accéder au tableau de bord
        </button>
    </form>

    <a href="{{ route('accueil') }}" class="back-link">
        <i class="bi bi-arrow-left me-1"></i> Retour à la boutique
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
