@extends('layouts.app')

@section('title', 'Accueil - TooAutoPro')

@section('content')
@php
    $wasabiService = app(\App\Services\WasabiService::class);
    $features = [
        [
            'initials' => 'PD',
            'title' => 'Pièces détachées',
            'description' => 'Accédez aux pièces utiles pour vos véhicules et vos interventions.',
            'image' => 'images/categorie_service/categorie-service-1774968841-avJmGf4YVa.png',
        ],
        [
            'initials' => 'SP',
            'title' => 'Services de proximité',
            'description' => 'Activez des services automobiles selon la zone et le besoin terrain.',
            'image' => 'images/categorie_service/categorie-service-1774968823-tddZePwEzi.png',
        ],
        [
            'initials' => 'AS',
            'title' => 'Alertes services',
            'description' => 'Anticipez les échéances et les actions prioritaires de votre flotte.',
            'image' => 'images/categorie_service/categorie-service-1774968807-Cxb4Hsgtct.png',
        ],
        [
            'initials' => 'PR',
            'title' => 'Paiements routiers',
            'description' => 'Centralisez les frais liés aux trajets, parkings et usages routiers.',
            'image' => 'images/categorie_service/categorie-service-1774968788-2bxzvbh8P8.png',
        ],
        [
            'initials' => 'DA',
            'title' => 'Documents auto',
            'description' => 'Gardez les documents importants disponibles et mieux organisés.',
            'image' => 'images/categorie_service/categorie-service-1774968769-gYbdjF92tV.png',
        ],
        [
            'initials' => 'BO',
            'title' => 'Boutiques',
            'description' => 'Retrouvez les produits et services adaptés à votre parc automobile.',
            'image' => 'images/categorie_service/categorie-service-1774968724-QZkiPrrH9W.png',
        ],
    ];

    $features = array_map(function ($feature) use ($wasabiService) {
        $feature['image_url'] = $wasabiService->temporaryUrl($feature['image']);

        return $feature;
    }, $features);
@endphp

<div class="home-page home-page-refined">
    <section class="hero-section home-hero text-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-kicker mb-3">Gestion automobile connectée</div>
                    <h1 class="home-hero-title mb-3">Pilotez votre flotte avec plus de clarté.</h1>
                    <p class="home-hero-copy mb-4">TooAutoPro centralise véhicules, documents, alertes et services partenaires dans une expérience simple pour les équipes qui veulent aller vite, sans perdre le contrôle.</p>
                    <div class="home-hero-actions">
                        <a href="/tarifs" class="btn btn-primary btn-lg">Demander un devis</a>
                        <a href="/fonctionnalites" class="btn btn-outline-light btn-lg">Voir les fonctionnalités</a>
                    </div>
                    <div class="home-proof-strip">
                        <div>
                            <strong>500+</strong>
                            <span>entreprises accompagnées</span>
                        </div>
                        <div>
                            <strong>15k+</strong>
                            <span>véhicules supervisés</span>
                        </div>
                        <div>
                            <strong>24/7</strong>
                            <span>services accessibles</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="home-product-panel" role="img" aria-label="Vue d'ensemble TooAutoPro">
                        <div class="product-panel-top">
                            <span>Tableau de bord</span>
                            <strong>Flotte active</strong>
                        </div>
                        <div class="product-panel-metrics">
                            <div>
                                <strong>128</strong>
                                <span>véhicules</span>
                            </div>
                            <div>
                                <strong>17</strong>
                                <span>alertes</span>
                            </div>
                            <div>
                                <strong>94%</strong>
                                <span>documents OK</span>
                            </div>
                        </div>
                        <div class="product-panel-list">
                            <div>
                                <span class="status-dot status-dot-green"></span>
                                <p>Maintenance programmée</p>
                                <strong>12 véhicules</strong>
                            </div>
                            <div>
                                <span class="status-dot status-dot-gold"></span>
                                <p>Documents à vérifier</p>
                                <strong>5 dossiers</strong>
                            </div>
                            <div>
                                <span class="status-dot"></span>
                                <p>Services partenaires</p>
                                <strong>32 demandes</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section home-section-tight">
        <div class="container">
            <div class="home-section-heading text-center mx-auto">
                <span>Pourquoi TooAutoPro</span>
                <h2>Une plateforme pensée pour les décisions rapides.</h2>
                <p>Les informations importantes deviennent lisibles, les priorités sont mieux suivies et les équipes collaborent dans un environnement unique.</p>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['Vision claire', 'Un aperçu rapide des véhicules, alertes, documents et services à traiter.'],
                    ['Moins de dispersion', 'Un espace commun pour remplacer les fichiers isolés et les suivis manuels.'],
                    ['Actions mieux suivies', 'Des priorités organisées pour réduire les oublis et les immobilisations.'],
                    ['Réseau utile', 'Des partenaires automobiles activables selon vos besoins opérationnels.'],
                ] as [$title, $text])
                    <div class="col-lg-3 col-md-6">
                        <article class="home-value-card">
                            <strong>{{ $title }}</strong>
                            <p>{{ $text }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="fonctionnalites" class="home-section home-feature-section">
        <div class="container">
            <div class="home-section-heading mx-auto text-center">
                <span>Fonctionnalités</span>
                <h2>Les modules essentiels pour gérer votre flotte.</h2>
                <p>Un ensemble compact d’outils pour suivre les véhicules, anticiper les besoins et déclencher les bons services.</p>
            </div>
            <div class="row g-4">
                @foreach ($features as $feature)
                    <div class="col-lg-4 col-md-6">
                        <article class="home-feature-card">
                            <div class="home-feature-media">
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
                            <div>
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['description'] }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="/fonctionnalites" class="btn btn-primary btn-lg">Voir toutes les fonctionnalités</a>
            </div>
        </div>
    </section>

    <section class="home-section home-process-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <div class="home-section-heading mb-0">
                        <span>Comment ça marche</span>
                        <h2>Un parcours simple pour structurer votre flotte.</h2>
                        <p>TooAutoPro aide vos équipes à passer d’un suivi dispersé à un pilotage plus fluide, étape par étape.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="home-process-list">
                        @foreach ([
                            ['01', 'Ajoutez vos véhicules', 'Structurez votre parc avec les informations utiles au suivi quotidien.'],
                            ['02', 'Centralisez les documents', 'Regroupez les pièces, dossiers et échéances dans un même espace.'],
                            ['03', 'Suivez les alertes', 'Anticipez les entretiens, renouvellements et actions prioritaires.'],
                            ['04', 'Activez les services', 'Collaborez avec les bons partenaires selon chaque besoin automobile.'],
                        ] as [$number, $title, $text])
                            <div class="home-process-item">
                                <span>{{ $number }}</span>
                                <div>
                                    <strong>{{ $title }}</strong>
                                    <p>{{ $text }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section home-audience-section">
        <div class="container">
            <div class="home-section-heading text-center mx-auto">
                <span>Pour qui ?</span>
                <h2>Des usages clairs pour chaque profil automobile.</h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['Gestionnaires de flotte', 'Piloter les véhicules, les alertes et les documents depuis une vue centralisée.'],
                    ['Entreprises', 'Donner aux équipes une solution claire pour mieux suivre les opérations automobiles.'],
                    ['Prestataires auto', 'Recevoir des demandes mieux structurées et collaborer plus efficacement.'],
                    ['Directions opérationnelles', 'Obtenir une lecture simple des priorités, coûts et actions à planifier.'],
                ] as [$title, $text])
                    <div class="col-lg-3 col-md-6">
                        <article class="home-audience-card">
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="home-section home-partner-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <div class="home-section-heading mb-0">
                        <span>Nos partenaires</span>
                        <h2>Un écosystème automobile pour couvrir les besoins terrain.</h2>
                        <p>TooAutoPro connecte votre flotte aux services utiles : maintenance, assistance, pièces, assurance et proximité.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="home-partner-grid">
                        @foreach (['Maintenance', 'Assurance', 'Pièces détachées', 'Assistance', 'Stations service', 'Services de proximité'] as $partner)
                            <div class="partner-tile">
                                <span>{{ $partner }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section home-testimonial-section">
        <div class="container">
            <div class="home-section-heading text-center mx-auto">
                <span>Ils nous font confiance</span>
                <h2>Des équipes plus sereines sur le suivi automobile.</h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['Logis Express', 'Transport urbain', 'TooAutoPro nous aide à anticiper les entretiens et à réduire les oublis.'],
                    ['Auto Services CI', 'Maintenance automobile', 'La centralisation des documents et alertes a rendu notre gestion plus simple.'],
                    ['FleetPro Solutions', 'Gestion de flotte', 'Nous gagnons du temps sur les suivis et les rapports mensuels.'],
                ] as [$company, $sector, $quote])
                    <div class="col-lg-4">
                        <article class="home-testimonial-card">
                            <p>“{{ $quote }}”</p>
                            <strong>{{ $company }}</strong>
                            <span>{{ $sector }}</span>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="home-section home-faq-section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-4">
                    <div class="home-section-heading mb-0">
                        <span>FAQ</span>
                        <h2>Les réponses rapides avant de démarrer.</h2>
                        <p>Pour plus de détails, consultez le centre de ressources complet.</p>
                        <a href="/ressources/faq" class="resource-link">Voir toute la FAQ</a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="accordion home-accordion" id="homeFaqAccordion">
                        @foreach ([
                            ['À qui s’adresse TooAutoPro ?', 'Aux entreprises, gestionnaires de flotte, prestataires et équipes qui veulent centraliser le suivi de leurs véhicules.'],
                            ['Puis-je gérer plusieurs véhicules ?', 'Oui, la plateforme est pensée pour suivre une flotte complète avec des informations organisées par véhicule.'],
                            ['Les documents sont-ils accessibles en ligne ?', 'Oui, vous pouvez centraliser les documents auto et mieux suivre les échéances importantes.'],
                            ['Comment demander un devis ?', 'La page Tarifs permet d’envoyer une demande avec votre contexte, votre volume de flotte et vos besoins prioritaires.'],
                        ] as $index => [$question, $answer])
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                        {{ $question }}
                                    </button>
                                </h2>
                                <div id="homeFaq{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#homeFaqAccordion">
                                    <div class="accordion-body">{{ $answer }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-cta text-white">
        <div class="container">
            <div class="features-cta-inner">
                <div>
                    <h2>Prêt à clarifier la gestion de votre flotte ?</h2>
                    <p>Recevez une proposition adaptée à vos véhicules, vos équipes et vos priorités.</p>
                </div>
                <a href="/tarifs" class="btn btn-primary btn-lg">Demander un devis</a>
            </div>
        </div>
    </section>
</div>
@endsection
