@extends('layouts.app')

@section('title', 'Contactez-nous - TooAutoPro')

@section('content')
<div class="enterprise-page contact-page">
    <section class="page-hero text-white">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-kicker mb-3">Contact</div>
                    <h1 class="page-title mb-3">Parlons de votre projet automobile.</h1>
                    <p class="page-subtitle mb-0">Une question, un partenariat, une candidature ou un besoin de démonstration ? Envoyez-nous votre message.</p>
                </div>
                <div class="col-lg-5">
                    <div class="quote-hero-card">
                        <span>Réponse estimée</span>
                        <strong>24h ouvrées</strong>
                        <p>Notre équipe vous répond avec le bon interlocuteur selon votre demande.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="quote-section">
        <div class="container">
            @if (session('contact_success'))
                <div class="quote-alert">{{ session('contact_success') }}</div>
            @endif

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <form method="POST" action="{{ route('contact.submit') }}" class="quote-form">
                        @csrf
                        <div class="quote-form-header">
                            <span>Message</span>
                            <h2>Contactez-nous</h2>
                            <p>Décrivez votre demande et nous reviendrons vers vous rapidement.</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contact_name" class="form-label">Nom complet *</label>
                                <input type="text" id="contact_name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contact_email" class="form-label">Email *</label>
                                <input type="email" id="contact_email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contact_subject" class="form-label">Sujet *</label>
                                <select id="contact_subject" name="subject" class="form-select @error('subject') is-invalid @enderror" required>
                                    <option value="">Sélectionner</option>
                                    <option value="demo" @selected(old('subject') === 'demo')>Demande de démonstration</option>
                                    <option value="partnership" @selected(old('subject') === 'partnership')>Partenariat</option>
                                    <option value="career" @selected(old('subject') === 'career')>Candidature</option>
                                    <option value="support" @selected(old('subject') === 'support')>Support ou question</option>
                                </select>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contact_phone" class="form-label">Téléphone</label>
                                <input type="tel" id="contact_phone" name="phone" value="{{ old('phone') }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="contact_message" class="form-label">Message *</label>
                                <textarea id="contact_message" name="message" rows="6" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg mt-4">Envoyer le message</button>
                    </form>
                </div>

                <div class="col-lg-4">
                    <aside class="quote-sidebar">
                        <div class="quote-side-card">
                            <h3>Coordonnées</h3>
                            <ul>
                                <li>Email: contact@tooautopro.com</li>
                                <li>Téléphone: +33 1 23 45 67 89</li>
                                <li>Support: réponse sous 24h ouvrées</li>
                            </ul>
                        </div>
                        <div class="quote-side-card quote-side-card-dark">
                            <span>Conseil</span>
                            <strong>Précisez votre besoin</strong>
                            <p>Indiquez le type de flotte, le nombre de véhicules et le délai souhaité pour une réponse plus précise.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
