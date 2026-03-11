<footer class="site-footer mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" class="brand-mark" onerror="this.style.display='none';">
                    <div>
                        <strong class="d-block">Commission de la CEEAC</strong>
                        <small>Plateforme SUIVI-DEC</small>
                    </div>
                </div>
                <p class="small mb-0">Plateforme institutionnelle de pilotage, de suivi, de redevabilite et de performance publique regionale.</p>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white">Liens rapides</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('public.about') }}">A propos</a></li>
                    <li><a href="{{ route('public.objectives') }}">Objectifs</a></li>
                    <li><a href="{{ route('public.modules') }}">Modules</a></li>
                    <li><a href="{{ route('public.process') }}">Processus de suivi</a></li>
                    <li><a href="{{ route('public.governance') }}">Gouvernance</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white">Conformite</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('public.security') }}">Securite et confidentialite</a></li>
                    <li><a href="{{ route('public.legal') }}">Mentions legales</a></li>
                    <li><a href="{{ route('public.privacy') }}">Politique de confidentialite</a></li>
                    <li><a href="{{ route('public.help') }}">Centre d'aide</a></li>
                    <li><a href="{{ route('public.contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2">
                <h6 class="text-white">Contact</h6>
                <p class="small mb-1">secretariat@ceeac.int</p>
                <p class="small mb-1">+241 11 44 55 66</p>
                <p class="small mb-0">Libreville, Gabon</p>
            </div>
        </div>
        <hr class="border-light-subtle mt-4">
        <div class="d-flex flex-column flex-md-row justify-content-between small">
            <span>&copy; {{ now()->year }} Commission de la CEEAC - SUIVI-DEC.</span>
            <span>Gouvernance regionale | Traçabilite | Redevabilite</span>
        </div>
    </div>
</footer>
