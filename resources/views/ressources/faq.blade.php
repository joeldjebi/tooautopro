@extends('layouts.app')

@section('title', 'FAQ - TooAutoPro')

@section('content')
<div class="enterprise-page resource-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">FAQ</div>
                    <h1 class="page-title mb-3">Les réponses essentielles pour mieux utiliser TooAutoPro.</h1>
                    <p class="page-subtitle mb-0">Retrouvez les questions fréquentes sur la gestion de flotte, les services, les accès et l'accompagnement.</p>
                </div>
                <div class="col-lg-5">
                    <div class="resource-hero-card">
                        <span>Support</span>
                        <strong>Réponse rapide</strong>
                        <p>Notre équipe vous accompagne pour configurer la plateforme, structurer vos véhicules et suivre vos demandes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="resource-section">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4">
                    <div class="section-heading mb-0">
                        <span>Questions fréquentes</span>
                        <h2>Un centre d'aide simple pour avancer sans friction.</h2>
                        <p>Les réponses sont organisées autour des usages les plus courants des gestionnaires et équipes terrain.</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="accordion resource-accordion" id="faqAccordion">
                        @foreach ([
                            ['Qui peut utiliser TooAutoPro ?', 'TooAutoPro s’adresse aux entreprises, gestionnaires de flotte, prestataires automobiles et équipes opérationnelles qui souhaitent centraliser le suivi de leurs véhicules.'],
                            ['Peut-on gérer plusieurs véhicules et conducteurs ?', 'Oui. La plateforme permet de structurer une flotte, de suivre les informations importantes et d’organiser les services liés à chaque véhicule.'],
                            ['Comment sont traitées les alertes ?', 'Les alertes aident à anticiper les échéances, les besoins d’intervention et les actions prioritaires selon les informations enregistrées dans la plateforme.'],
                            ['Les partenaires peuvent-ils intervenir sur la plateforme ?', 'Oui, l’écosystème TooAutoPro facilite la collaboration avec des partenaires sélectionnés selon les besoins de services automobiles.'],
                            ['Comment demander une démonstration ou un devis ?', 'Vous pouvez passer par la page Tarifs pour envoyer une demande de devis, ou par la page Contact pour préciser votre besoin.'],
                            ['La solution est-elle adaptée aux grandes flottes ?', 'Oui. TooAutoPro est pensé pour accompagner des organisations avec des besoins évolutifs, depuis une flotte réduite jusqu’à des volumes plus importants.'],
                        ] as $index => [$question, $answer])
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faqItem{{ $index }}">
                                        {{ $question }}
                                    </button>
                                </h2>
                                <div id="faqItem{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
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
                    <h2>Vous avez une question spécifique ?</h2>
                    <p>Notre équipe peut vous orienter selon votre flotte, vos contraintes et vos priorités.</p>
                </div>
                <a href="/entreprise/contact" class="btn btn-primary btn-lg">Contactez-nous</a>
            </div>
        </div>
    </section>
</div>
@endsection
