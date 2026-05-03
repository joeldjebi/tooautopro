<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TooAutoPro - Gestion de Flotte Automobile')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_tooauto_pro.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light app-navbar">
        <div class="container">
            <a class="navbar-brand app-brand d-flex align-items-center" href="/">
                <span class="brand-mark">
                    <img src="{{ asset('images/logo_tooauto_pro.png') }}" alt="TooAutoPro Logo">
                </span>
            </a>
            <button class="navbar-toggler app-navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav nav-menu mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('fonctionnalites') ? 'active' : '' }}" href="/fonctionnalites">Fonctionnalités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('tarifs') ? 'active' : '' }}" href="/tarifs">Tarifs</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('entreprise*') || request()->is('a-propos') ? 'active' : '' }}" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            Entreprise
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/entreprise/a-propos">À propos</a></li>
                            <li><a class="dropdown-item" href="/entreprise/partenaires">Partenaires</a></li>
                            <li><a class="dropdown-item" href="/entreprise/offres-emploi">Offres d'emploi</a></li>
                            <li><a class="dropdown-item" href="/entreprise/contact">Contactez-nous</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('ressources*') ? 'active' : '' }}" href="#" id="navbarDropdown2" role="button" data-bs-toggle="dropdown">
                            Ressources
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/ressources/faq">FAQ</a></li>
                            <li><a class="dropdown-item" href="/ressources/videos">Vidéos</a></li>
                            <li><a class="dropdown-item" href="/ressources/temoignages">Témoignages</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="nav-actions">
                    <a href="https://flotte.tooauto.com/login" target="_blank" class="btn btn-login">Se connecter</a>
                    <a href="https://flotte.tooauto.com/register" target="_blank" class="btn btn-primary">Créer une flotte</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark-custom text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">TooAutoPro</h5>
                    <p class="text-muted">Solution complète pour la gestion de votre flotte automobile.</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Entreprise</h5>
                    <ul class="list-unstyled">
                        <li><a href="/a-propos" class="text-muted text-decoration-none">À propos</a></li>
                        <li><a href="/tarifs" class="text-muted text-decoration-none">Tarifs</a></li>
                        <li><a href="/fonctionnalites" class="text-muted text-decoration-none">Fonctionnalités</a></li>
                        <li><a href="/entreprise/contact" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Ressources</h5>
                    <ul class="list-unstyled">
                        <li><a href="/ressources/faq" class="text-muted text-decoration-none">FAQ</a></li>
                        <li><a href="/ressources/videos" class="text-muted text-decoration-none">Vidéos</a></li>
                        <li><a href="/ressources/temoignages" class="text-muted text-decoration-none">Témoignages</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Contact</h5>
                    <p class="text-muted mb-1">Email: contact@tooautopro.com</p>
                    <p class="text-muted mb-1">Téléphone: +33 1 23 45 67 89</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="text-muted mb-0">&copy; 2026 TooAutoPro. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>
