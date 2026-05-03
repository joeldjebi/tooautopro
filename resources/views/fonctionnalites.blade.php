@extends('layouts.app')

@section('title', 'Fonctionnalités - TooAutoPro')

@section('content')
@php
    $wasabiService = app(\App\Services\WasabiService::class);
    $features = [
        [
            'initials' => 'PD',
            'title' => 'Pièces détachées',
            'description' => 'Catalogue de pièces, commandes simplifiées et suivi des besoins de remplacement.',
            'image' => 'images/categorie_service/categorie-service-1774968841-avJmGf4YVa.png',
        ],
        [
            'initials' => 'SP',
            'title' => 'Services de proximité',
            'description' => 'Repérez garages, contrôles techniques et services auto proches de vos véhicules.',
            'image' => 'images/categorie_service/categorie-service-1774968823-tddZePwEzi.png',
        ],
        [
            'initials' => 'AS',
            'title' => 'Alertes services',
            'description' => 'Recevez des rappels clairs pour entretiens, révisions et échéances critiques.',
            'image' => 'images/categorie_service/categorie-service-1774968807-Cxb4Hsgtct.png',
        ],
        [
            'initials' => 'PR',
            'title' => 'Paiements routiers',
            'description' => 'Centralisez péages, parkings et frais liés aux déplacements de votre flotte.',
            'image' => 'images/categorie_service/categorie-service-1774968788-2bxzvbh8P8.png',
        ],
        [
            'initials' => 'DA',
            'title' => 'Documents auto',
            'description' => 'Rangez cartes grises, assurances et contrôles dans un espace toujours accessible.',
            'image' => 'images/categorie_service/categorie-service-1774968769-gYbdjF92tV.png',
        ],
        [
            'initials' => 'AA',
            'title' => 'Actions auto',
            'description' => 'Activez des opérations commerciales, offres et actions ciblées pour vos usagers.',
            'image' => 'images/categorie_service/categorie-service-1774968740-QnrDQRLo9l.png',
        ],
        [
            'initials' => 'BO',
            'title' => 'Boutiques',
            'description' => 'Proposez des produits, accessoires et équipements auto dans un parcours simple.',
            'image' => 'images/categorie_service/categorie-service-1774968724-QZkiPrrH9W.png',
        ],
        [
            'initials' => 'TV',
            'title' => 'TooAuto TV',
            'description' => 'Diffusez contenus vidéo, conseils pratiques et informations utiles aux conducteurs.',
            'image' => 'images/categorie_service/categorie-service-1774968668-9RIlrGQlLG.png',
        ],
        [
            'initials' => 'IA',
            'title' => 'Infos auto',
            'description' => 'Partagez actualités, réglementations et tendances du secteur automobile.',
            'image' => 'images/categorie_service/categorie-service-1774968651-4i2vcKl19G.png',
        ],
        [
            'initials' => 'IN',
            'title' => 'Infractions',
            'description' => 'Suivez les infractions, les statuts et les actions à mener sans perdre le fil.',
            'image' => 'images/categorie_service/categorie-service-1774968637-QSNNAlK0H7.png',
        ],
        [
            'initials' => 'QZ',
            'title' => 'Quiz auto',
            'description' => 'Animez votre communauté avec des quiz et formats pédagogiques courts.',
            'image' => 'images/categorie_service/categorie-service-1774968623-j9cOsN3YiU.png',
        ],
        [
            'initials' => 'EA',
            'title' => 'Events auto',
            'description' => 'Mettez en avant salons, rencontres, ateliers et événements automobiles.',
            'image' => 'images/categorie_service/categorie-service-1774968609-rGzYXmn7Ye.png',
        ],
        [
            'initials' => 'AP',
            'title' => 'Auto promo',
            'description' => 'Créez des promotions ciblées pour augmenter la visibilité des offres auto.',
            'image' => 'images/categorie_service/categorie-service-1774968582-W4SeXG07dM.png',
        ],
        [
            'initials' => 'PM',
            'title' => 'Prestataires mobiles',
            'description' => 'Connectez vos usagers à des prestataires capables d’intervenir sur site.',
            'image' => 'images/categorie_service/categorie-service-1774968491-zJnynmb0PJ.png',
        ],
        [
            'initials' => 'NP',
            'title' => 'Nos partenaires',
            'description' => 'Valorisez votre réseau de partenaires et facilitez leur découverte.',
            'image' => 'images/categorie_service/categorie-service-1774968852-t0pLFg7tsu.png',
        ],
    ];

    $features = array_map(function ($feature) use ($wasabiService) {
        $feature['image_url'] = $wasabiService->temporaryUrl($feature['image']);

        return $feature;
    }, $features);
@endphp

<div class="features-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">Suite fonctionnelle TooAutoPro</div>
                    <h1 class="page-title mb-3">Toutes les fonctionnalités pour piloter votre écosystème auto.</h1>
                    <p class="page-subtitle mb-0">Une interface organisée pour vos opérations, vos services, vos partenaires et vos usagers.</p>
                </div>
                <div class="col-lg-5">
                    <div class="features-summary">
                        <div>
                            <strong>{{ count($features) }}</strong>
                            <span>modules actifs</span>
                        </div>
                        <div>
                            <strong>1</strong>
                            <span>expérience unifiée</span>
                        </div>
                        <div>
                            <strong>24/7</strong>
                            <span>accès aux services</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-grid-section">
        <div class="container">
            <div class="section-heading">
                <span>Catalogue</span>
                <h2>Des modules pensés pour les usages réels</h2>
                <p>Chaque fonctionnalité reste rapide à identifier, simple à explorer et cohérente avec le parcours utilisateur.</p>
            </div>

            <div class="row g-3 g-lg-4">
                @foreach ($features as $feature)
                    <div class="col-xl-4 col-md-6">
                        <article class="feature-module-card">
                            <div class="feature-module-media">
                                @if ($feature['image_url'])
                                    <img
                                        src="{{ $feature['image_url'] }}"
                                        alt="{{ $feature['title'] }}"
                                        loading="lazy"
                                        onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');"
                                    >
                                    <span class="feature-icon d-none">{{ $feature['initials'] }}</span>
                                @else
                                    <span class="feature-icon">{{ $feature['initials'] }}</span>
                                @endif
                            </div>
                            <div class="feature-module-body">
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['description'] }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="features-cta text-white">
        <div class="container">
            <div class="features-cta-inner">
                <div>
                    <h2>Prêt à structurer votre gestion auto ?</h2>
                    <p>Créez votre flotte et activez les services utiles à votre organisation.</p>
                </div>
                <a href="https://flotte.tooauto.com/register" target="_blank" class="btn btn-primary btn-lg">Commencer maintenant</a>
            </div>
        </div>
    </section>
</div>
@endsection
