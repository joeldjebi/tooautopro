<?php

use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/fonctionnalites', function () {
    return view('fonctionnalites');
});

Route::get('/tarifs', function () {
    return view('tarifs');
});

Route::post('/demande-devis', function () {
    $validated = request()->validate([
        'company' => ['required', 'string', 'max:160'],
        'name' => ['required', 'string', 'max:160'],
        'email' => ['required', 'email', 'max:190'],
        'phone' => ['required', 'string', 'max:40'],
        'fleet_size' => ['required', 'string', 'max:30'],
        'timeline' => ['nullable', 'string', 'max:40'],
        'modules' => ['nullable', 'array'],
        'modules.*' => ['string', 'max:80'],
        'message' => ['nullable', 'string', 'max:2000'],
    ]);

    QuoteRequest::create([
        'company' => $validated['company'],
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'fleet_size' => $validated['fleet_size'],
        'timeline' => $validated['timeline'] ?? null,
        'modules' => $validated['modules'] ?? [],
        'message' => $validated['message'] ?? null,
        'status' => 'new',
    ]);

    return back()->with('quote_success', 'Votre demande de devis a bien été enregistrée. Notre équipe vous recontactera rapidement.');
})->name('quote.request');

Route::get('/a-propos', function () {
    return view('a-propos');
});

Route::get('/entreprise/a-propos', function () {
    return view('a-propos');
});

Route::get('/entreprise/partenaires', function () {
    return view('partenaires');
});

Route::get('/entreprise/offres-emploi', function () {
    return view('offres-emploi');
});

Route::get('/entreprise/contact', function () {
    return view('contact');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/ressources/faq', function () {
    return view('ressources.faq');
});

Route::get('/ressources/videos', function () {
    return view('ressources.videos');
});

Route::get('/ressources/temoignages', function () {
    return view('ressources.temoignages');
});

Route::post('/contact', function () {
    request()->validate([
        'name' => ['required', 'string', 'max:160'],
        'email' => ['required', 'email', 'max:190'],
        'subject' => ['required', 'string', 'max:80'],
        'phone' => ['nullable', 'string', 'max:40'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    return back()->with('contact_success', 'Votre message a bien été envoyé. Notre équipe vous répondra rapidement.');
})->name('contact.submit');
