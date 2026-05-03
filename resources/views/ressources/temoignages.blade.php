@extends('layouts.app')

@section('title', 'Témoignages - TooAutoPro')

@section('content')
<div class="enterprise-page resource-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">Témoignages</div>
                    <h1 class="page-title mb-3">Des équipes automobiles plus sereines au quotidien.</h1>
                    <p class="page-subtitle mb-0">Découvrez comment TooAutoPro aide les organisations à mieux suivre leurs véhicules, services et priorités.</p>
                </div>
                <div class="col-lg-5">
                    <div class="enterprise-hero-panel">
                        <div>
                            <strong>+38%</strong>
                            <span>de temps gagné sur le suivi</span>
                        </div>
                        <div>
                            <strong>92%</strong>
                            <span>des équipes mieux informées</span>
                        </div>
                        <div>
                            <strong>24h</strong>
                            <span>pour structurer une flotte pilote</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="resource-section">
        <div class="container">
            <div class="section-heading text-center mx-auto">
                <span>Retours clients</span>
                <h2>Ils gagnent en clarté sur leurs opérations</h2>
                <p>Des exemples de bénéfices observés par des profils variés : gestion, terrain, direction et partenaires.</p>
            </div>

            <div class="row g-4">
                @foreach ([
                    ['Aminata K.', 'Responsable flotte', 'TooAutoPro nous a permis de mieux visualiser les échéances et de réduire les oublis sur les véhicules les plus sollicités.'],
                    ['Marc D.', 'Directeur opérations', 'La plateforme donne une lecture plus claire des priorités. Les équipes savent quoi traiter, quand et avec quel partenaire.'],
                    ['Sarah M.', 'Gestionnaire administrative', 'Nous avons regroupé les documents, alertes et demandes dans un même espace. Le suivi est plus simple pour tout le monde.'],
                    ['Jean-Baptiste L.', 'Prestataire automobile', 'Les échanges avec les clients sont plus structurés. On comprend mieux le besoin et les interventions sont plus faciles à prioriser.'],
                    ['Nadia B.', 'Office manager', 'La prise en main est rapide. Les informations importantes sont accessibles sans passer par plusieurs fichiers dispersés.'],
                    ['Karim T.', 'Chef de parc', 'Le gain principal est la visibilité. Nous avons une meilleure vue sur la flotte et les actions à planifier.'],
                ] as [$name, $role, $quote])
                    <div class="col-lg-4 col-md-6">
                        <article class="testimonial-card">
                            <div class="testimonial-stars" aria-label="5 étoiles">★★★★★</div>
                            <p>“{{ $quote }}”</p>
                            <div class="testimonial-author">
                                <span>{{ substr($name, 0, 1) }}</span>
                                <div>
                                    <strong>{{ $name }}</strong>
                                    <small>{{ $role }}</small>
                                </div>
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
                    <h2>Votre équipe peut obtenir le même niveau de clarté.</h2>
                    <p>Présentez-nous votre contexte et recevez une proposition adaptée à votre flotte.</p>
                </div>
                <a href="/tarifs" class="btn btn-primary btn-lg">Demander un devis</a>
            </div>
        </div>
    </section>
</div>
@endsection
