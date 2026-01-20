@extends('layouts.app')

@section('title', 'Mentions légales - AMARINTE')
@section('description', 'Mentions légales d\'AMARINTE - Informations légales concernant l\'éditeur du site, l\'hébergeur, la propriété intellectuelle et la protection des données personnelles.')
@section('keywords', 'mentions légales, AMARINTE, RGPD, propriété intellectuelle, protection des données')
@section('mobile_subtitle', 'Mentions légales')

@section('footer')

@section('content')
<!-- Header avec bannière -->
<header class="mentions-header">
    <div class="header-content">
        <h1 class="header-title">Mentions légales</h1>
    </div>
</header>

<!-- Section principale -->
<section class="mentions-main">
    <div class="mentions-container">
        <div class="mentions-content">
            
            <!-- Section 1: Éditeur du site -->
            <div class="mentions-section">
                <h2 class="section-title">1. Éditeur du site</h2>
                <div class="section-content">
                    <p><strong>Nom / Raison sociale :</strong> Annick DELECROIX, opérant sous la marque AMARINTE</p>
                    <p><strong>Forme juridique :</strong> Entreprise individuelle</p>
                    <p><strong>Adresse du siège social :</strong> 22 rue de l'Ormeteau 77176 Savigny le Temple FRANCE</p>
                    <p><strong>Capital social :</strong> Sans objet</p>
                    <p><strong>Numéro RCS / SIREN :</strong> 523 959 682</p>
                    <p><strong>Numéro TVA intracommunautaire :</strong> FR72 523 959 682</p>
                    <p><strong>Nom du responsable de la publication :</strong> Annick DELECROIX</p>
                    <p><strong>Contact :</strong> 
                        <a href="mailto:adelecroix@amarinte.com" class="contact-link">adelecroix@amarinte.com</a> 
                        - Mob. +33 6 12 38 53 89
                    </p>
                </div>
            </div>

            <!-- Section 2: Hébergeur du site -->
            <div class="mentions-section">
                <h2 class="section-title">2. Hébergeur du site</h2>
                <div class="section-content">
                    <p><strong>Nom de l'hébergeur :</strong> Hostinger International Ltd.</p>
                    <p><strong>Adresse :</strong> 61 Lordou Vironos Street, 6023 Larnaca, Chypre</p>
                    <p><strong>Téléphone :</strong> +370 52 14 14 60</p>
                </div>
            </div>

            <!-- Section 3: Propriété intellectuelle -->
            <div class="mentions-section">
                <h2 class="section-title">3. Propriété intellectuelle</h2>
                <div class="section-content">
                    <p>Tout le contenu du site (textes, images, logos, graphismes, vidéos, icônes, etc.) est protégé par le droit d'auteur.</p>
                    <p>Toute reproduction, représentation, modification, publication, adaptation de tout ou partie des éléments du site est interdite, sauf autorisation écrite préalable.</p>
                </div>
            </div>

            <!-- Section 4: Protection des données personnelles (RGPD) -->
            <div class="mentions-section">
                <h2 class="section-title">4. Protection des données personnelles (RGPD)</h2>
                <div class="section-content">
                    <p>Les informations collectées via les formulaires du site sont destinées à permettre une prise de contact par mail ou par téléphone, aux fins de répondre à une demande de renseignements, une demande de présentation ou de prise de rendez-vous.</p>
                    <p>Conformément au RGPD, l'utilisateur dispose d'un droit d'accès, de rectification et de suppression de ses données.</p>
                    <p>Pour exercer ce droit, contactez l'éditeur du site à l'adresse suivante : 
                        <a href="mailto:adelecroix@amarinte.com" class="contact-link">adelecroix@amarinte.com</a> 
                        ou laissez un message sur le formulaire du site Internet.
                    </p>
                </div>
            </div>

            <!-- Section 5: Responsabilité -->
            <div class="mentions-section">
                <h2 class="section-title">5. Responsabilité</h2>
                <div class="section-content">
                    <p>L'éditeur du site ne pourra être tenu responsable des dommages directs et indirects causés au matériel de l'utilisateur lors de l'accès au site.</p>
                </div>
            </div>

            <!-- Section 6: Cookies -->
            <div class="mentions-section">
                <h2 class="section-title">6. Cookies</h2>
                <div class="section-content">
                    <p>Le site peut utiliser des cookies pour améliorer la navigation et les services. L'utilisateur peut configurer son navigateur pour les accepter ou les refuser.</p>
                </div>
            </div>

            <!-- Informations de mise à jour -->
            <div class="update-section">
                <p class="update-text">Dernière mise à jour : {{ date('d/m/Y') }}</p>
            </div>
        </div>

        <!-- Bouton de retour -->
        <div class="return-section">
            <a href="{{ route('home') }}" class="return-button">
                <svg class="return-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Retour à l'accueil
            </a>
        </div>
    </div>
</section>

<style>
:root {
    --primary: #5c9bd6;
    --secondary: #44aa00;
    --dark-gray: #72717c;
    --text-color: #4a5568;
    --lightest: #f7fafc;
    --white: #ffffff;
    --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.05);
    --transition: all 0.4s cubic-bezier(0.215, 0.61, 0.355, 1);
    --radius-md: 12px;
}

body {
    overflow-x: hidden;
    background-color: var(--lightest);
    font-family: 'Jost', sans-serif;
    color: var(--text-color);
    line-height: 1.7;
}

/* Header avec design cohérent AMARINTE */
.mentions-header {
    width: 100%;
    position: relative;
    margin-top: 65px;
}

.header-content {
    width: 100%;
    height: 40vh;
    background-image: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url('../images/nos_points_excellence.png');
    background-size: 100% auto;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-title {
    font-family: 'AUDREY', 'Jost', sans-serif;
    font-size: 42px;
    color: white;
    letter-spacing: 4px;
    font-weight: normal;
    text-transform: uppercase;
    text-shadow: 0 2px 8px rgba(0,0,0,0.7), 0 4px 15px rgba(0,0,0,0.4), 0 1px 3px rgba(0,0,0,0.8);
    margin-bottom: 15px;
    position: relative;
    display: inline-block;
}

.header-title::after {
    content: "";
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background-color: white;
    border-radius: 3px;
}

/* Section principale */
.mentions-main {
    position: relative;
    background-color: var(--lightest);
}

.mentions-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 2rem;
}

.mentions-content {
    background: var(--white);
    border-radius: var(--radius-md);
    padding: 3rem;
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(0, 0, 0, 0.03);
    position: relative;
    z-index: 2;
}

/* Sections des mentions */
.mentions-section {
    margin-bottom: 3rem;
    position: relative;
}

.mentions-section:last-child {
    margin-bottom: 0;
}

.section-title {
    font-family: 'AUDREY', 'Jost', sans-serif;
    font-size: 1.75rem;
    font-weight: 300;
    color: var(--dark-gray);
    margin: 0 0 1.5rem 0;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    position: relative;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--primary);
}

.section-content {
    margin-top: 1.5rem;
}

.section-content p {
    font-family: 'Jost', sans-serif;
    font-size: 1rem;
    line-height: 1.8;
    color: var(--text-color);
    margin-bottom: 1rem;
    font-weight: 300;
}

.section-content p:last-child {
    margin-bottom: 0;
}

.section-content p strong {
    font-weight: 500;
    color: var(--dark-gray);
}

/* Liens de contact */
.contact-link {
    color: var(--primary);
    text-decoration: none;
    font-weight: 400;
    transition: all 0.2s ease;
    border-bottom: 1px solid transparent;
}

.contact-link:hover {
    color: #4a90c2;
    border-bottom-color: #4a90c2;
}

/* Section de mise à jour */
.update-section {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(114, 113, 124, 0.2);
    text-align: center;
}

.update-text {
    font-family: 'Jost', sans-serif;
    font-size: 0.9rem;
    color: var(--dark-gray);
    font-weight: 300;
    opacity: 0.8;
    margin: 0;
}

/* Section retour */
.return-section {
    margin-top: 3rem;
    text-align: center;
}

.return-button {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 2rem;
    background-color: var(--primary);
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-family: 'Jost', sans-serif;
    font-weight: 400;
    font-size: 1rem;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(92, 155, 214, 0.3);
}

.return-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(92, 155, 214, 0.4);
    background-color: #4a90c2;
    color: white;
}

.return-icon {
    width: 20px;
    height: 20px;
    transition: transform 0.3s ease;
}

.return-button:hover .return-icon {
    transform: translateX(-3px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .mentions-header {
        display: none;
    }
    
    .header-content {
        display: none;
    }
    
    .header-title {
        font-size: 28px;
        letter-spacing: 2px;
    }
    
    .mentions-main {
        padding: 3rem 0;
        margin-top: 2rem; /* Ajouter un espace entre la navbar et le contenu */
    }
    
    .mentions-container {
        padding: 0 1rem;
    }
    
    .mentions-content {
        padding: 2rem 1.5rem;
    }
    
    .section-title {
        font-size: 1.5rem;
        letter-spacing: 1px;
    }
    
    .section-content p {
        font-size: 0.95rem;
    }
    
    .return-button {
        padding: 0.75rem 1.5rem;
        font-size: 0.95rem;
    }
    
    /* Ajout du titre mobile */
    .mentions-main::before {
        content: "Mentions légales";
        display: block;
        font-family: 'AUDREY', 'Jost', sans-serif;
        font-size: 2rem;
        color: var(--dark-gray);
        letter-spacing: 2px;
        font-weight: 300;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 3px solid var(--primary);
    }
}

@media (max-width: 480px) {
    .mentions-content {
        padding: 1.5rem 1rem;
    }
    
    .section-title {
        font-size: 1.25rem;
    }
    
    .section-content p {
        font-size: 0.9rem;
    }
    
    .mentions-main::before {
        font-size: 1.75rem;
        letter-spacing: 1px;
    }
}
</style>
@endsection
