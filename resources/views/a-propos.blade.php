@extends('layouts.app')

@section('title', 'À propos - TooAutoPro')

@section('content')
<div class="enterprise-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">À propos</div>
                    <h1 class="page-title mb-3">Nous simplifions la gestion automobile pour les organisations ambitieuses.</h1>
                    <p class="page-subtitle mb-0">TooAutoPro centralise les services, documents, alertes et partenaires pour donner aux entreprises une meilleure maîtrise de leur flotte.</p>
                </div>
                <div class="col-lg-5">
                    <div class="enterprise-hero-panel">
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
            </div>
        </div>
    </section>

    <section class="enterprise-section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="section-heading mb-0">
                        <span>Notre mission</span>
                        <h2>Créer une expérience automobile plus claire, plus fiable et plus connectée.</h2>
                        <p>TooAutoPro est né d’un constat simple: la gestion automobile implique trop d’outils dispersés. Notre plateforme rassemble les usages essentiels dans un environnement unique, lisible et évolutif.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="enterprise-story-card">
                        <p>Nous aidons les gestionnaires, prestataires et équipes opérationnelles à suivre les véhicules, anticiper les échéances, activer des services et collaborer avec un réseau automobile de confiance.</p>
                        <p>Notre approche privilégie la simplicité, la sécurité des données et l’efficacité terrain.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="enterprise-section bg-light">
        <div class="container">
            <div class="section-heading text-center mx-auto">
                <span>Nos valeurs</span>
                <h2>Les principes qui guident notre produit</h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['Innovation', 'Des services utiles, conçus pour évoluer avec les besoins du marché automobile.'],
                    ['Sécurité', 'Une attention constante portée à la confidentialité et à la fiabilité des données.'],
                    ['Proximité', 'Une plateforme pensée pour les usages réels des entreprises et prestataires.'],
                    ['Excellence', 'Une expérience claire, stable et soignée à chaque étape du parcours.'],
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

    <section class="features-cta text-white">
        <div class="container">
            <div class="features-cta-inner">
                <div>
                    <h2>Découvrir TooAutoPro en action</h2>
                    <p>Parlez-nous de votre flotte et recevez une proposition adaptée.</p>
                </div>
                <a href="/tarifs" class="btn btn-primary btn-lg">Demander un devis</a>
            </div>
        </div>
    </section>
</div>
@endsection
