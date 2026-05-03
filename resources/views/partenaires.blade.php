@extends('layouts.app')

@section('title', 'Partenaires - TooAutoPro')

@section('content')
<div class="enterprise-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">Partenaires</div>
                    <h1 class="page-title mb-3">Construisons un réseau automobile plus utile pour les entreprises.</h1>
                    <p class="page-subtitle mb-0">Garages, assureurs, distributeurs, prestataires mobiles et services spécialisés peuvent rejoindre l’écosystème TooAutoPro.</p>
                </div>
                <div class="col-lg-5">
                    <div class="enterprise-hero-panel">
                        <div>
                            <strong>+ visibilité</strong>
                            <span>auprès des flottes</span>
                        </div>
                        <div>
                            <strong>+ services</strong>
                            <span>activables dans l’app</span>
                        </div>
                        <div>
                            <strong>+ proximité</strong>
                            <span>avec les usagers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="enterprise-section">
        <div class="container">
            <div class="section-heading">
                <span>Profils recherchés</span>
                <h2>Des partenaires pour couvrir les besoins clés de l’automobile</h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['Garages et maintenance', 'Révisions, diagnostics, réparations et interventions planifiées.'],
                    ['Assurance et assistance', 'Services de protection, dépannage et accompagnement conducteur.'],
                    ['Pièces et accessoires', 'Distribution, disponibilité et offres ciblées pour les véhicules.'],
                    ['Prestataires mobiles', 'Interventions à domicile, sur site ou en déplacement.'],
                ] as [$title, $text])
                    <div class="col-lg-3 col-md-6">
                        <div class="enterprise-value-card">
                            <strong>{{ $title }}</strong>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="enterprise-section bg-light">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="section-heading mb-0">
                        <span>Pourquoi nous rejoindre</span>
                        <h2>Un canal direct vers des besoins qualifiés</h2>
                        <p>TooAutoPro rapproche les entreprises de prestataires fiables et accessibles. Votre offre devient plus visible, plus simple à solliciter et mieux intégrée au parcours de gestion automobile.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="enterprise-story-card">
                        <ul class="enterprise-list">
                            <li>Présence dans un écosystème orienté flotte et professionnels.</li>
                            <li>Découverte facilitée par catégories de services.</li>
                            <li>Possibilité de proposer offres, contenus et services ciblés.</li>
                            <li>Relation plus fluide avec les gestionnaires et usagers.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-cta text-white">
        <div class="container">
            <div class="features-cta-inner">
                <div>
                    <h2>Vous souhaitez devenir partenaire ?</h2>
                    <p>Contactez notre équipe pour présenter votre activité.</p>
                </div>
                <a href="/entreprise/contact" class="btn btn-primary btn-lg">Nous contacter</a>
            </div>
        </div>
    </section>
</div>
@endsection
