@extends('layouts.app')

@section('title', 'Offres d’emploi - TooAutoPro')

@section('content')
<div class="enterprise-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">Carrières</div>
                    <h1 class="page-title mb-3">Rejoignez une équipe qui transforme les services automobiles.</h1>
                    <p class="page-subtitle mb-0">Nous recherchons des profils curieux, rigoureux et orientés terrain pour construire une plateforme utile aux entreprises et aux conducteurs.</p>
                </div>
                <div class="col-lg-5">
                    <div class="enterprise-hero-panel">
                        <div>
                            <strong>Produit</strong>
                            <span>UX, mobile, web</span>
                        </div>
                        <div>
                            <strong>Business</strong>
                            <span>partenariats, support</span>
                        </div>
                        <div>
                            <strong>Ops</strong>
                            <span>déploiement, qualité</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="enterprise-section">
        <div class="container">
            <div class="section-heading">
                <span>Postes ouverts</span>
                <h2>Opportunités actuelles</h2>
                <p>Les recrutements évoluent selon nos projets. Vous pouvez aussi envoyer une candidature spontanée.</p>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['Customer Success Manager', 'Accompagner les entreprises dans l’adoption de TooAutoPro.', 'Temps plein'],
                    ['Business Developer Partenaires', 'Développer le réseau de garages, assureurs et prestataires.', 'Temps plein'],
                    ['Product Designer UI/UX', 'Concevoir des parcours simples pour les usages automobile terrain.', 'Freelance ou CDI'],
                ] as [$title, $text, $type])
                    <div class="col-lg-4">
                        <div class="job-card">
                            <span>{{ $type }}</span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                            <a href="/entreprise/contact" class="btn btn-login">Postuler</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="enterprise-section bg-light">
        <div class="container">
            <div class="section-heading text-center mx-auto">
                <span>Culture</span>
                <h2>Ce que nous valorisons</h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['Clarté', 'Des échanges simples, précis et orientés action.'],
                    ['Responsabilité', 'Chacun porte son périmètre avec sérieux et autonomie.'],
                    ['Qualité', 'Nous préférons les expériences utiles aux effets de vitrine.'],
                    ['Impact', 'Nous construisons pour des utilisateurs qui travaillent avec nos outils.'],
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
</div>
@endsection
