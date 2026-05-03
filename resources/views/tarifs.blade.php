@extends('layouts.app')

@section('title', 'Demande de devis - TooAutoPro')

@section('content')
<div class="quote-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">Devis personnalisé</div>
                    <h1 class="page-title mb-3">Construisons l’offre adaptée à votre flotte.</h1>
                    <p class="page-subtitle mb-0">Décrivez votre organisation, vos véhicules et vos besoins. Notre équipe vous prépare une proposition claire et dimensionnée.</p>
                </div>
                <div class="col-lg-5">
                    <div class="quote-hero-card">
                        <span>Réponse estimée</span>
                        <strong>24h ouvrées</strong>
                        <p>Un conseiller vous recontacte avec une recommandation fonctionnelle et commerciale.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="quote-section">
        <div class="container">
            @if (session('quote_success'))
                <div class="quote-alert">
                    {{ session('quote_success') }}
                </div>
            @endif

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <form method="POST" action="{{ route('quote.request') }}" class="quote-form">
                        @csrf

                        <div class="quote-form-header">
                            <span>Votre demande</span>
                            <h2>Informations pour le devis</h2>
                            <p>Les champs marqués d’un astérisque sont nécessaires pour qualifier votre besoin.</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="company" class="form-label">Entreprise *</label>
                                <input type="text" id="company" name="company" value="{{ old('company') }}" class="form-control @error('company') is-invalid @enderror" required>
                                @error('company')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nom complet *</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email professionnel *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Téléphone *</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="fleet_size" class="form-label">Taille de flotte *</label>
                                <select id="fleet_size" name="fleet_size" class="form-select @error('fleet_size') is-invalid @enderror" required>
                                    <option value="">Sélectionner</option>
                                    <option value="1-10" @selected(old('fleet_size') === '1-10')>1 à 10 véhicules</option>
                                    <option value="11-50" @selected(old('fleet_size') === '11-50')>11 à 50 véhicules</option>
                                    <option value="51-200" @selected(old('fleet_size') === '51-200')>51 à 200 véhicules</option>
                                    <option value="200+" @selected(old('fleet_size') === '200+')>Plus de 200 véhicules</option>
                                </select>
                                @error('fleet_size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="timeline" class="form-label">Délai de déploiement</label>
                                <select id="timeline" name="timeline" class="form-select">
                                    <option value="">Non défini</option>
                                    <option value="urgent" @selected(old('timeline') === 'urgent')>Urgent</option>
                                    <option value="1-month" @selected(old('timeline') === '1-month')>Sous 1 mois</option>
                                    <option value="3-months" @selected(old('timeline') === '3-months')>Sous 3 mois</option>
                                    <option value="later" @selected(old('timeline') === 'later')>Plus tard</option>
                                </select>
                            </div>
                        </div>

                        <div class="quote-options">
                            <h3>Modules souhaités</h3>
                            <div class="quote-check-grid">
                                @foreach (['Gestion flotte', 'Documents auto', 'Alertes services', 'Services de proximité', 'Paiements routiers', 'Boutiques', 'Partenaires', 'Reporting'] as $module)
                                    <label class="quote-check">
                                        <input type="checkbox" name="modules[]" value="{{ $module }}" @checked(in_array($module, old('modules', []), true))>
                                        <span>{{ $module }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label">Décrivez votre besoin</label>
                            <textarea id="message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Ex: nombre de sites, types de véhicules, intégrations attendues, contraintes internes...">{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Envoyer la demande</button>
                    </form>
                </div>

                <div class="col-lg-4">
                    <aside class="quote-sidebar">
                        <div class="quote-side-card">
                            <h3>Ce que vous recevez</h3>
                            <ul>
                                <li>Une recommandation des modules utiles</li>
                                <li>Une estimation adaptée à votre flotte</li>
                                <li>Un échange pour préciser le périmètre</li>
                                <li>Un plan de déploiement progressif</li>
                            </ul>
                        </div>
                        <div class="quote-side-card quote-side-card-dark">
                            <span>Besoin rapide ?</span>
                            <strong>contact@tooautopro.com</strong>
                            <p>Ajoutez “Devis urgent” dans l’objet de votre message.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
