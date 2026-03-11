<nav class="navbar navbar-expand-lg navbar-dark navbar-public sticky-top shadow-sm">
    <div class="container py-1">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo CEEAC" class="brand-mark" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');">
            <span class="d-none badge bg-light text-primary">CEEAC</span>
            <span>
                <span class="fw-bold d-block lh-1">SUIVI-DEC</span>
                <small class="opacity-75">Commission de la CEEAC</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="publicNav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#why">Pourquoi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#features">Fonctionnalites</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#process">Processus</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.modules') }}">Modules</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.help') }}">Aide</a></li>
                <li class="nav-item ms-lg-3">
                    @auth
                        <a class="btn btn-sm btn-warning" href="{{ route('dashboard') }}">Acces plateforme</a>
                    @else
                        <a class="btn btn-sm btn-warning" href="{{ route('login') }}">Se connecter</a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
