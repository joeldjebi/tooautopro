@extends('layouts.app')

@section('title', 'Vidéos - TooAutoPro')

@section('content')
<div class="enterprise-page resource-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">Vidéos</div>
                    <h1 class="page-title mb-3">Découvrez TooAutoPro en quelques formats courts.</h1>
                    <p class="page-subtitle mb-0">Des vidéos pour comprendre les usages clés : flotte, alertes, services, partenaires et pilotage quotidien.</p>
                </div>
                <div class="col-lg-5">
                    <div class="resource-hero-card">
                        <span>Format</span>
                        <strong>3 à 5 min</strong>
                        <p>Des contenus pensés pour aller droit au besoin métier, sans détour inutile.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="resource-section">
        <div class="container">
            <div class="section-heading text-center mx-auto">
                <span>Bibliothèque vidéo</span>
                <h2>Comprendre les fonctionnalités principales</h2>
                <p>Une sélection de modules pour visualiser les parcours les plus importants.</p>
            </div>

            <div class="row g-4">
                @foreach ([
                    ['Premiers pas', 'Configurer votre espace, ajouter vos véhicules et organiser les informations essentielles.', '04:20'],
                    ['Alertes et suivi', 'Anticiper les échéances, détecter les priorités et fluidifier les actions terrain.', '03:45'],
                    ['Services partenaires', 'Activer les bons services automobiles et collaborer avec un réseau adapté.', '05:10'],
                    ['Pilotage de flotte', 'Suivre les indicateurs utiles pour prendre de meilleures décisions opérationnelles.', '04:55'],
                    ['Expérience conducteur', 'Centraliser les demandes et simplifier les interactions des utilisateurs.', '03:30'],
                    ['Reporting', 'Partager les informations clés avec les équipes et garder une vision claire.', '04:05'],
                ] as [$title, $text, $duration])
                    <div class="col-lg-4 col-md-6">
                        <article class="resource-video-card">
                            <div class="resource-video-thumb">
                                <span class="resource-play" aria-hidden="true"></span>
                                <small>{{ $duration }}</small>
                            </div>
                            <div class="resource-video-body">
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                                <a href="/entreprise/contact" class="resource-link">Voir la vidéo</a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
