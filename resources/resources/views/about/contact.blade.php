@extends('layouts.app')

@section('title', 'Contact - AMARINTE | Conseil en stratégie internationale')
@section('description', 'Contactez AMARINTE pour vos projets de développement international. Annick SVAY-DELECROIX vous accompagne dans votre stratégie de croissance à l\'étranger. Fontainebleau, France.')
@section('keywords', 'contact AMARINTE, conseil export, stratégie internationale, Annick SVAY-DELECROIX, Fontainebleau, développement international, accompagnement PME ETI')
@section('og_title', 'Contact AMARINTE - Conseil en stratégie internationale')
@section('og_description', 'Contactez notre experte en stratégie internationale pour développer votre entreprise à l\'étranger. Conseil personnalisé pour PME et ETI.')
@section('twitter_title', 'Contact AMARINTE - Conseil en stratégie internationale')
@section('twitter_description', 'Contactez AMARINTE pour vos projets de développement international. Expertise en stratégie de croissance à l\'étranger.')

@section('footer')


@section('additional_styles')
<link href="{{ asset('css/contact.css') }}" rel="stylesheet">
<style>
  @media (max-width: 768px) {
    .contact-baseline {
      display: none !important;
    }
  }
</style>
@endsection

@section('additional_scripts')
<script src="{{ asset('js/contact.js') }}"></script>
@endsection

@section('content')
<!-- En-tête mobile générique (visible uniquement sur mobile) -->
<div class="mobile-page-header" style="display: none;">
    <h1 class="mobile-page-title">Nous contacter</h1>
    <p class="mobile-page-subtitle">Stratégies pour croître à l'international</p>
</div>

<div class="contact-intro-image mobile-only">
    <img src="{{ asset('images/mobile/contact.png') }}" alt="Contact">
</div>


<!-- Section héro avec image en arrière-plan -->
<div class="contact-hero">
    <div class="contact-hero-image">
        <div class="contact-hero-content">
            <h1 class="contact-hero-title">Nous contacter</h1>
        </div>
    </div>
    
</div>

<!-- Baseline sous l'image -->
<div class="contact-baseline">
Stratégies pour croître à l'international</div>

<!-- Section principale avec fond texturé -->
<div class="contact-main">
    <div class="contact-container">
        
        <div class="contact-content">
            <!-- Formulaire de contact -->
            <div class="contact-form-container">
                <h3 class="contact-form-title">Formulaire</h3>
                
                <div id="formErrors" class="mt-3"></div>
                <div id="formSuccess" class="mt-3">Merci pour votre message ! Nous vous répondrons dans les plus brefs délais.</div>
                
                <form id="contactForm" action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label" for="prenom">Votre prénom :</label>
                        <input type="text" id="prenom" name="prenom" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="nom">Votre nom :</label>
                        <input type="text" id="nom" name="nom" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="fonction">Votre fonction :</label>
                        <input type="text" id="fonction" name="fonction" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="entreprise">Votre entreprise ou organisation :</label>
                        <input type="text" id="entreprise" name="entreprise" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Votre e-mail :</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="message">Votre message :</label>
                        <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <div class="custom-checkbox-container robot-check">
                            <input type="checkbox" id="not_robot" name="not_robot" class="custom-checkbox" required>
                            <label for="not_robot">Je ne suis pas un robot</label>
                        </div>
                        
                        <button type="submit" class="contact-submit">Envoyer</button>
                    </div>
                </form>
            </div>
            
            <!-- Informations de contact -->
            <div class="contact-info">
                <div class="contact-info-logo">
                    <img src="{{ asset('images/logoarbre.webp') }}" alt="Logo AMARINTE">
                </div>
                
                <h3 class="info-title">AMARINTE</h3>
                <address class="contact-address">
                    Annick SVAY-DELECROIX<br>
                    28 rue de Fleury<br>
                    77300 Fontainebleau<br>
                    FRANCE<br>
                    <span class="contact-email"><i class="fas fa-envelope"></i> adelecroix@amarinte.com</span><br>
                    <span class="contact-phone"><i class="fas fa-phone"></i> +33 6 12 38 53 89</span>
                </address>
                
                <!-- Section réseaux sociaux -->
                <div class="contact-social">
                    <h4 class="social-title">Nous suivre</h4>
                    <div class="social-icons">
                        <a href="https://fr.linkedin.com/in/annick-svay-delecroix-6302187a" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 