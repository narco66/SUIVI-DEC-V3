<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SUIVI-DEC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 mb-3">Bienvenue sur SUIVI-DEC</h1>
                <p class="text-secondary mb-4">
                    Plateforme institutionnelle de suivi des decisions communautaires de la CEEAC.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Acceder au tableau de bord</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Se connecter</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary">Demander un acces</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</body>
</html>
