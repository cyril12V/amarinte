<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <!-- SEO Meta Tags -->
  <title>@yield('title', 'AMARINTE – Stratégies de croissance internationale')</title>
  <meta name="description" content="@yield('description', 'AMARINTE conseille, accompagne et forme les dirigeants de PME et ETI dans la stratégie internationale, l\'alignement export et le déploiement à l\'étranger.')">
  <meta name="keywords" content="@yield('keywords', 'stratégie internationale, conseil export, PME ETI, croissance internationale, développement export, accompagnement international, formation export, Annick SVAY-DELECROIX')">
  <meta name="author" content="Annick SVAY-DELECROIX">
  <meta name="robots" content="index, follow">
  <meta name="language" content="French">
  <meta name="geo.region" content="FR-77">
  <meta name="geo.placename" content="Fontainebleau">
  <meta name="geo.position" content="48.4084;2.7019">
  <meta name="ICBM" content="48.4084, 2.7019">
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon/favicon.svg') }}">
  <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon/favicon-96x96.png') }}">
  <link rel="shortcut icon" href="{{ asset('images/favicon/favicon.ico') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-touch-icon.png') }}">
  <link rel="manifest" href="{{ asset('images/favicon/site.webmanifest') }}">
  
  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="@yield('og_title', 'AMARINTE – Stratégies de croissance internationale')">
  <meta property="og:description" content="@yield('og_description', 'Conseil, accompagnement et formation pour les dirigeants de PME et ETI dans leur stratégie internationale.')">
  <meta property="og:image" content="{{ asset('images/favicon/web-app-manifest-512x512.png') }}">
  <meta property="og:image:width" content="512">
  <meta property="og:image:height" content="512">
  <meta property="og:image:alt" content="AMARINTE - Logo">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="AMARINTE">
  <meta property="og:locale" content="fr_FR">
  <meta property="og:locale:alternate" content="en_US">
  
  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('twitter_title', 'AMARINTE – Stratégies de croissance internationale')">
  <meta name="twitter:description" content="@yield('twitter_description', 'Conseil, accompagnement et formation pour les dirigeants de PME et ETI dans leur stratégie internationale.')">
  <meta name="twitter:image" content="{{ asset('images/favicon/web-app-manifest-512x512.png') }}">
  <meta name="twitter:image:alt" content="AMARINTE - Logo">
  <meta name="twitter:site" content="@AMARINTE">
  <meta name="twitter:creator" content="@AMARINTE">
  
  <!-- Additional SEO Meta Tags -->
  <meta name="theme-color" content="#87af34" media="(max-width: 768px)">
  <meta name="theme-color" content="#5c9bd6" media="(min-width: 769px)">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="AMARINTE">
  <meta name="application-name" content="AMARINTE">
  <meta name="msapplication-TileColor" content="#87af34">
  <meta name="msapplication-TileImage" content="{{ asset('images/favicon/web-app-manifest-512x512.png') }}">
  <meta name="format-detection" content="telephone=yes">
  <meta name="mobile-web-app-capable" content="yes">
  
  <!-- Business Information Schema -->
  <meta itemprop="name" content="AMARINTE">
  <meta itemprop="description" content="@yield('description', 'AMARINTE conseille, accompagne et forme les dirigeants de PME et ETI dans la stratégie internationale, l\'alignement export et le déploiement à l\'étranger.')">
  <meta itemprop="image" content="{{ asset('images/favicon/web-app-manifest-512x512.png') }}">
  
  <!-- Additional Keywords for SEO -->
  <meta name="classification" content="Business, Consulting, International Trade">
  <meta name="target" content="PME, ETI, Exportateurs, Dirigeants">
  <meta name="coverage" content="Worldwide">
  <meta name="distribution" content="Global">
  <meta name="rating" content="General">
  <meta name="revisit-after" content="7 days">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Canonical URL -->
  <link rel="canonical" href="{{ url()->current() }}">
  
  <!-- Vite Assets (Tailwind CSS) -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
  
  <!-- Preload de l'image LCP critique -->
  <link rel="preload" as="image" href="{{ asset('images/carousel_1.webp') }}" type="image/webp">
  <link rel="preload" as="image" href="{{ asset('images/carousel_1.png') }}" type="image/png">
  
  <!-- Preload de la police critique AUDREY -->
  <link rel="preload" as="font" href="{{ asset('fonts/AUDREY/AUDREY-Normal.otf') }}" type="font/otf" crossorigin>
  
  <!-- Polices Google Fonts avec preload et optimisations -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Jost:wght@100;200;300;400;500&display=swap">
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@100;200;300;400;500&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Jost:wght@100;200;300;400;500&display=swap" rel="stylesheet"></noscript>
  
  <!-- CSS critique inline pour LCP optimisé -->
  <style>
    /* Police critique */
    @font-face {
      font-family: 'AUDREY';
      src: url('{{ asset('fonts/AUDREY/AUDREY-Normal.otf') }}') format('opentype');
      font-weight: normal;
      font-style: normal;
      font-display: swap;
    }
    
    /* Loader de chargement de page */
    #page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: white;
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 99999;
      transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.3s ease;
    }
    
    #page-loader.loaded {
      transform: translateY(-100%);
      opacity: 0;
    }
    
    /* Empêcher le scroll pendant le chargement */
    body.loading {
      overflow: hidden;
    }
    
    .loader-medallion {
      background-color: white;
      border: 10px solid #5c9bd6;
      border-radius: 50%;
      padding: 30px;
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100px;
      height: 100px;
      box-shadow: 0 10px 40px rgba(92, 155, 214, 0.4);
      animation: loaderPulse 1.5s ease-in-out infinite;
    }
    
    @keyframes loaderPulse {
      0%, 100% {
        transform: scale(1);
        box-shadow: 0 10px 40px rgba(92, 155, 214, 0.4);
      }
      50% {
        transform: scale(1.1);
        box-shadow: 0 15px 50px rgba(92, 155, 214, 0.6);
      }
    }
    
    .loader-medallion img {
      width: 90px;
      height: 125px;
      object-fit: contain;
      animation: logoRotate 2s ease-in-out infinite;
    }
    
    @keyframes logoRotate {
      0%, 100% {
        transform: rotate(0deg) scale(1);
      }
      50% {
        transform: rotate(5deg) scale(1.05);
      }
    }
    
    @media (max-width: 768px) {
      /* Couleur de fond vert pour mobile (overscroll uniquement) */
      html {
        background-color: #44aa00;
      }
      
      .loader-medallion {
        width: 70px;
        height: 70px;
        padding: 20px;
        border: 8px solid #5c9bd6;
      }
      
      .loader-medallion img {
        width: 60px;
        height: 85px;
      }
    }
    
    /* CSS critique pour le hero carousel (LCP) */
    .hero {
      position: relative;
      height: 70vh;
      margin-top: 70px;
      overflow: hidden;
    }
    
    .carousel {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
    }
    
    .carousel-slide {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }
    
    .carousel-slide.active {
      opacity: 1;
    }
    
    .carousel-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      z-index: 1;
    }
    
    .carousel-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.6));
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      text-align: center;
      padding: 0 20px;
      z-index: 2;
    }
    
    .carousel-text {
      font-size: 20px;
      font-weight: 300;
      max-width: 90%;
      line-height: 1.4;
      text-shadow: 0 2px 10px rgba(0,0,0,0.5);
      padding: 0 20px;
      text-align: center;
      margin: 0 auto;
      color: rgba(255, 255, 255, 0.85);
      font-family: 'Jost', sans-serif;
      font-style: italic;
      opacity: 0.9;
    }
    
    /* CSS critique pour la vidéo */
    .video-container {
      max-width: 800px;
      margin: 0 auto;
      position: relative;
      background-color: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 10px 15px rgba(0, 0, 0, 0.05);
      border: 1px solid rgba(0, 0, 0, 0.03);
      z-index: 2;
    }
    
    /* Bordure bleue tout autour du cadre vidéo */
    .video-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: 3px solid #5c9bd6;
      border-radius: 12px;
      box-sizing: border-box;
      pointer-events: none;
    }
    
    .video-container video {
      width: 100%;
      max-width: 100%;
      height: auto;
      border-radius: 0 0 15px 15px;
      display: block;
    }
    
    /* Styles pour la citation vidéo */
    .video-quote-container {
      margin: 20px auto 30px;
      max-width: 650px;
      text-align: center;
    }
    
    .video-quote {
      position: relative;
      display: inline-block;
      text-align: left;
      padding-left: 80px;
      max-width: 100%;
    }
    
    .quote-mark-open {
      position: absolute;
      left: 0;
      top: -20px;
      font-size: 150px;
      font-family: "Times New Roman", serif;
      color: #72717c;
      line-height: 0.8;
      font-weight: normal;
      opacity: 0.7;
    }
    
    .quote-vertical-line {
      position: absolute;
      left: 65px;
      top: 0;
      width: 3px;
      height: 100%;
      background-color: #72717c;
      opacity: 0.4;
    }
    
    .quote-content {
      padding-left: 20px;
      position: relative;
    }
    
    .video-description {
      font-size: 19px;
      line-height: 1.7;
      color: #72717c;
      margin: 0 0 15px 0;
      font-weight: 300;
      font-family: 'Jost', sans-serif;
    }
    
    .video-description em {
      font-style: italic;
      font-weight: 400;
    }
    
    .quote-signature {
      font-size: 16px;
      color: #72717c;
      margin: 0;
      font-weight: 400;
      font-family: 'Jost', sans-serif;
      text-align: right;
      letter-spacing: 0.5px;
    }
    
    /* ====== NAVBAR DESKTOP (ORIGINALE) ====== */
    .navbar {
      height: auto;
      min-height: initial;
      padding: 5px 0;
      max-height: 65px;
      overflow: visible;
      margin-bottom: 0;
      position: relative;
      background-color: #72717c !important;
      color: white;
    }
    
    .navbar-wave-image {
      display: block !important;
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 250%;
      background-image: url("{{ asset('images/wave_navbar.png') }}");
      background-size: 100% 100%;
      background-position: center;
      background-repeat: no-repeat;
      z-index: 1 !important;
    }
    
    .mobile-logo {
      display: none;
    }
    
    .navbar-logo-image {
      height: 30px;
      width: auto;
      margin-left: -10px;
    }

    /* Ajustements responsives pour la position du logo navbar */
    @media (min-width: 992px) and (max-width: 1199px) {
      .navbar-logo-image { margin-left: -8px; }
    }
    @media (min-width: 1200px) and (max-width: 1599px) {
      .navbar-logo-image { margin-left: -10px; }
    }
    @media (min-width: 1600px) and (max-width: 2399px) {
      .navbar-logo-image { margin-left: -12px; }
    }
    @media (min-width: 2400px) {
      .navbar-logo-image { margin-left: -14px; }
    }
    
    .navbar-container {
      padding-top: 0;
      padding-bottom: 0;
      max-height: 55px;
      overflow: visible;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    
    .navbar-logo, .navbar-menu, .navbar-link, .navbar-item, .dropdown-menu, .dropdown-item, .hamburger {
      position: relative;
      z-index: 10;
    }
    
    /* Ajustements du logo */
    .navbar-logo {
      margin-left: 45px;
      padding-bottom: 15px;
      padding-top: 10px;
      color: white;
      text-decoration: none;
      font-family: 'Jost', sans-serif;
      font-size: 24px;
      font-weight: 500;
      letter-spacing: 2px;
    }
    
    /* Classe spécifique pour AMARINTE navbar avec même style que baseline */
    .navbar-amarinte {
      margin-top: 2em;
      margin-left: -2.7em;
      color: white;
      text-decoration: none;
      font-family: 'AUDREY', 'Jost', sans-serif;
      font-size: 22px;
      font-weight: 300;
      letter-spacing: 2px;
      text-transform: uppercase;
      z-index: 6;
      position: relative;
    }
    
    /* Ajustements des liens desktop */
    .navbar-link {
      color: rgba(255, 255, 255, 0.85) !important;
      font-size: 0.95em;
    }
    
    .navbar-link:hover {
      color: white !important;
    }
    
    .hamburger-line {
      background-color: white !important;
    }
    
    /* Dropdown desktop */
    .dropdown-menu {
      background-color: rgba(114, 113, 124, 0.9) !important;
    }
    
    .dropdown-item {
      color: rgba(255, 255, 255, 0.85) !important;
      font-size: 0.9em;
    }
    
    .dropdown-item:hover {
      background-color: rgba(255, 255, 255, 0.1) !important;
      color: white !important;
    }
    
    /* Supprime la marge entre la navbar et le contenu qui suit */
    main {
      margin-top: 0;
      padding-top: 0;
    }
    
    /* Abaisser fortement le header sur desktop pour éviter le chevauchement avec la navbar */
    @media (min-width: 992px) {
      .hero-container {
        margin-top: 78px;
      }
    }

    

    body {
      overflow-x: hidden;
    }

    /* Masquer les headers mobiles sur desktop */
    .mobile-hero-header,
    .uniform-mobile-header {
      display: none !important;
    }

    /* Masquer hamburger et menu mobile sur desktop */
    .mobile-hamburger,
    .mobile-menu {
      display: none !important;
    }

    /* Ajout pour le menu à droite - système flexbox */
    .navbar-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      position: relative;
    }
    
    .navbar-menu {
      display: flex;
      list-style: none;
      margin: 0;
      padding: 0;
      gap: 0px;
    }
    
    /* Spacer pour maintenir les liens à droite */
    .navbar-spacer {
      display: none; /* Plus nécessaire avec justify-content: space-between */
    }

    /* CSS pour les headers version mobile - images dans le header */
    .mobile-header-image {
      width: 100%;
      height: auto;
      object-fit: cover;
      display: block;
    }
    
    .mobile-header-container {
      width: 100%;
      position: relative;
      overflow: hidden;
    }
    
    .mobile-header-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .mobile-header-title {
      color: white;
      font-family: 'AUDREY', 'Jost', sans-serif;
      font-size: 24px;
      font-weight: 300;
      letter-spacing: 2px;
      text-transform: uppercase;
      text-shadow: 0 2px 8px rgba(0,0,0,0.7);
      text-align: center;
      padding: 0 20px;
    }
    
    /* Style pour le footer simplifié */
    .wave-footer-transition {
      width: 100%;
      overflow: hidden;
      line-height: 0;
      margin-top: -40px;
      position: relative;
      background: var(--lightest);
    }
    
    .wave-footer-image {
  width: 100%;
  object-fit: cover;
  display: block;
    }
    
    .simplified-footer {
      background-color: #72717c;
      padding: 25px 0;
      margin-top: -20px;
      position: relative;
      z-index: 1;
    }
    
    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 30px;
      position: relative;
      z-index: 2;
    }
    
    .footer-links {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      gap: 15px;
    }
    
    .footer-brand {
      color: #ffffff;
      font-family: 'Jost', sans-serif;
      font-size: 24px;
      font-weight: 400;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 5px;
    }
    
    .footer-credits {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 5px;
      justify-content: center;
    }
    
    .footer-copyright {
      color: white;
      font-family: 'Jost', sans-serif;
      font-size: 12px;
      font-weight: 300;
      text-align: center;
    }
    
    .footer-copyright-row {
      margin-top: 2px;
    }
    
    .footer-links-row {
      display: flex;
      align-items: center;
      gap: 15px;
      justify-content: center;
      flex-wrap: wrap;
    }
    
    .footer-link {
      color: white;
      font-size: 14px;
      text-decoration: none;
      font-family: 'Jost', sans-serif;
      font-size: 14px;
      font-weight: 300;
      transition: all 0.3s ease;
    }
    
    .footer-link:hover {
      color: white;
      text-decoration: underline;
    }
    
    .footer-separator {
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      font-weight: 300;
    }
    
    .footer-agency {
      color: white;
      font-family: 'Jost', sans-serif;
      font-size: 14px;
      font-weight: 300;
      font-style: italic;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .footer-agency:hover {
      color: white;
      text-decoration: underline;
    }
    
    /* ===== CORRECTIONS POUR TOUS LES NIVEAUX DE DÉZOOM ===== */
    
    /* Dézoom -25% (75%) - Écran équivalent ~1600px */
    @media (min-width: 1600px) and (max-width: 2399px) {
      .navbar-amarinte {
        margin-left: -200px !important;
        margin-bottom: -25px !important;
      }
      
      .navbar-menu {
        margin-right: -250px !important;
      }
      
      .hero-logo {
        top: 120px !important;
        left: 5% !important;
      }
    }
    
    /* Dézoom -50% (50%) - Écran équivalent ~2400px */
    @media (min-width: 2400px) and (max-width: 3199px) {
      .navbar-amarinte {
        margin-left: -700px !important;
        margin-bottom: -55px !important;
      }
      
      .navbar-menu {
        margin-right: -750px !important;
      }
      
      .hero-logo {
        top: 205px !important;
        left: 6% !important;
      }
    }
    
    /* Dézoom -67% (33%) - Écran équivalent ~3200px */
    @media (min-width: 3200px) and (max-width: 4799px) {
      .navbar-amarinte {
        margin-left: -1200px !important;
        margin-bottom: -80px !important;
      }
      
      .navbar-menu {
        margin-right: -1300px !important;
      }
      
      .hero-logo {
        top: 320px !important;
        left: 7% !important;
      }
    }
    
    /* Dézoom -75% (25%) - Écran équivalent ~4800px */
    @media (min-width: 4800px) {
      .navbar-amarinte {
        margin-left: -2000px !important;
        margin-bottom: -100px !important;
      }
      
      .navbar-menu {
        margin-right: -2100px !important;
      }
      
      .hero-logo {
        top: 450px !important;
        left: 8% !important;
      }
    }

    /* ===== NAVBAR MOBILE SIMPLE (JUSTE BARRE GRISE) ===== */
    @media (max-width: 768px) {
      .navbar-wave-image {
        display: none !important;
      }

      .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 50px;
        background: #72717c;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
      }

      .navbar-container {
        display: none;
      }

      /* Hamburger menu mobile - AMÉLIORÉ */
      .mobile-hamburger {
        display: flex !important;
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        padding: 8px;
        z-index: 1001;
        position: relative;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
      }

      .mobile-hamburger:hover {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 6px;
        transform: scale(1.05);
      }

      .mobile-hamburger:active {
        transform: scale(0.95);
      }

      /* Hamburger icon lines - Animation améliorée */
      .hamburger-icon {
        display: block;
        width: 22px;
        height: 2px;
        background-color: white;
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 2px;
      }

      .hamburger-icon::before,
      .hamburger-icon::after {
        content: '';
        display: block;
        width: 22px;
        height: 2px;
        background-color: white;
        position: absolute;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 2px;
      }

      .hamburger-icon::before {
        top: -6px;
      }

      .hamburger-icon::after {
        top: 6px;
      }

      /* Animation du hamburger quand actif */
      .mobile-hamburger.active .hamburger-icon {
        background-color: transparent;
      }

      .mobile-hamburger.active .hamburger-icon::before {
        transform: rotate(45deg) translate(4px, 4px);
      }

      .mobile-hamburger.active .hamburger-icon::after {
        transform: rotate(-45deg) translate(5px, -5px);
      }

      /* Menu mobile - SIMPLE ET JOLI */
      .mobile-menu {
        position: fixed;
        top: 60px;
        left: 0;
        width: 100%;
        background: #72717c;
        z-index: 1000;
        display: none;
        max-height: calc(100vh - 60px);
        overflow-y: auto;
        overflow-x: hidden;
      }

      .mobile-menu.active {
        display: block !important;
        animation: slideDownSmooth 0.3s ease-out;
      }

      @keyframes slideDownSmooth {
        from {
          opacity: 0;
          transform: translateY(-20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* Liens principaux - TRÈS VISIBLES */
      .mobile-menu-item {
        display: block;
        color: white;
        text-decoration: none;
        padding: 18px 20px;
        font-family: 'Jost', sans-serif;
        font-size: 16px;
        font-weight: 400;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: background-color 0.3s ease;
        background: transparent;
        text-align: left;
        width: 100%;
        cursor: pointer;
        position: relative;
        box-sizing: border-box;
      }

      .mobile-menu-item:hover,
      .mobile-menu-item:focus {
        background: rgba(255, 255, 255, 0.15);
        color: white;
      }

      .mobile-menu-item:active {
        background: rgba(255, 255, 255, 0.2);
      }

      /* Flèches fixes pour les dropdowns */
      .mobile-menu-item[onclick]::after {
        content: '▼';
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        color: rgba(255, 255, 255, 0.8);
        transition: transform 0.3s ease;
      }

      /* Flèche qui tourne quand le submenu est ouvert */
      .mobile-menu-item[onclick].active::after {
        transform: translateY(-50%) rotate(180deg);
      }

      /* Submenu - LIENS TRÈS VISIBLES */
      .mobile-submenu {
        background: rgba(0, 0, 0, 0.2);
        display: none;
      }

      .mobile-submenu.active {
        display: block;
      }

      .mobile-submenu-item {
        padding: 15px 30px;
        font-size: 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.9);
        transition: background-color 0.3s ease;
        box-sizing: border-box;
      }

      .mobile-submenu-item:hover,
      .mobile-submenu-item:focus {
        background: rgba(255, 255, 255, 0.1);
        color: white;
      }

      .mobile-submenu-item:last-child {
        border-bottom: none;
      }

      /* Amélioration de la lisibilité */
      .mobile-menu-item,
      .mobile-submenu-item {
        line-height: 1.4;
      }

      /* Afficher le logo sur mobile */
      .mobile-logo,
      .navbar-logo,
      .navbar-logo-image {
        /* display: none !important; */
      }
      
      /* Afficher le lien AMARINTE à gauche sur mobile */
      .navbar-amarinte {
        /* display: block !important; */
        /* color: white; */
        /* text-decoration: none; */
        /* font-family: 'AUDREY', 'Jost', sans-serif; */
        font-size: 20px;
        /* font-weight: 300; */
        letter-spacing: 1px;
        /* text-transform: uppercase; */
        /* transition: opacity 0.3s; */
        /* position: relative; */
        margin-left: -6em;
        margin-bottom: 2em;
    }
      
      .navbar-amarinte:hover {
        opacity: 0.8;
        color: white;
      }
      
      /* Nouvelles règles CSS pour mobile-hero-header et navbar */
      .mobile-hero-header {
        display: block !important;
        background: #72717c;
        padding: 40px 20px 10px;
        text-align: center;
        position: relative;
        margin-bottom: revert-layer;
        align-items: center;
        justify-content: center;
      }
      
      .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 60px;
        background: #72717c;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
      }

      body {
        padding-top: 50px;
      }

      /* Headers mobile - styles spécifiques */
      .mobile-header-container {
        height: 200px;
        margin-top: 0;
      }
      
      .mobile-header-image {
        height: 100%;
        min-height: 200px;
      }
      
      .mobile-header-title {
        font-size: 20px;
        letter-spacing: 1.5px;
      }

      /* Header mobile uniforme pour toutes les pages */
      .uniform-mobile-header {
        display: block;
        background: linear-gradient(135deg, #72717c 0%, #5c9bd6 100%);
        padding: 40px 20px 50px;
        text-align: center;
        position: relative;
        margin-top: 0;
      }
      
      .uniform-mobile-content {
        max-width: 300px;
        margin: 0 auto;
      }
      
      .uniform-mobile-title {
        font-family: 'AUDREY', 'Jost', sans-serif;
        font-size: 32px;
        color: white;
        font-weight: 300;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin: 0 0 15px 0;
        text-shadow: 0 2px 8px rgba(0,0,0,0.4);
      }
      
      .uniform-mobile-subtitle {
        font-family: 'Jost', sans-serif;
        font-size: 16px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 300;
        letter-spacing: 1.5px;
        margin: 0;
        text-shadow: 0 1px 3px rgba(0,0,0,0.3);
      }
      
      /* ===== HOMEPAGE MOBILE PERSONNALISÉE ===== */

      /* Header mobile pour la page d'accueil - remplace le carousel */
      .mobile-hero-header {
        display: block !important;
        background: linear-gradient(135deg, #72717c 0%, #5c9bd6 100%);
        padding: 40px 20px 50px;
        text-align: center;
        position: relative;
        margin-top: 0;
        min-height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      
      .mobile-hero-content {
        max-width: 320px;
        margin: 0 auto;
      }
      
      .mobile-logo-container {
        width: 100px;
        height: 100px;
        margin: 0 auto 25px;
        border-radius: 50%;
        border: 4px solid white;
        padding: 12px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      }
      
      .mobile-hero-logo {
        width: 100%;
        height: 100%;
        object-fit: contain;
      }
      
      .mobile-hero-title {
        font-family: 'AUDREY', 'Jost', sans-serif;
        font-size: 32px;
        color: white;
        font-weight: 300;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin: 0 0 15px 0;
        text-shadow: 0 3px 10px rgba(0,0,0,0.4);
      }
      
      .mobile-hero-subtitle {
        font-family: 'Jost', sans-serif;
        font-size: 16px;
        color: rgba(255, 255, 255, 0.95);
        font-weight: 300;
        letter-spacing: 1.5px;
        margin: 0;
        text-shadow: 0 2px 5px rgba(0,0,0,0.3);
        line-height: 1.4;
      }
      
      /* Affichage conditionnel du header mobile homepage - seulement sur mobile */
      body.homepage .mobile-hero-header {
        display: block !important;
      }
      
      /* Hero carousel mobile - MASQUÉ mais on garde le header mobile homepage */
      .hero {
        display: none !important;
      }
      
      .carousel {
        display: none !important;
      }
      
      .carousel-slide {
        display: none !important;
      }
      
      .carousel-overlay {
        display: none !important;
      }
      
      .carousel-text {
        display: none !important;
      }
      
      /* Hero-container visible pour garder le header mobile homepage */
      .hero-container {
        display: block;
        position: relative;
      }
      
      /* Baseline mobile */
      .baseline {
        font-size: 18px;
        padding: 20px 15px;
        letter-spacing: 1.5px;
      }
      
      /* About section mobile */
      .about-section {
        padding: 40px 0;
      }
      
      .left-aligned-text {
        width: 95%;
        margin: 30px auto;
        padding: 20px 15px;
      }
      
      .left-aligned-text .about-text {
        font-size: 16px;
        line-height: 1.7;
        padding-left: 0;
        margin-left: 0;
      }
      
      .bracketed-text-right {
        width: 95%;
        margin: 30px auto;
        padding: 20px 15px 30px 15px;
        background: rgba(92, 155, 214, 0.05);
        border-radius: 12px;
      }
      
      .bracketed-text-right .about-text {
        font-style: italic;
      }
      
      /* Masquer la version desktop avec brackets sur mobile */
      .desktop-brackets {
        display: none !important;
      }
      
      /* Afficher la version mobile en italique */
      .mobile-italic {
        display: block !important;
        font-size: 13px;
        line-height: 1.6;
        color: #555;
        text-align: center;
        padding: 0 10px;
      }
      
      .mobile-italic em {
        font-style: italic;
        font-weight: 300;
      }
      
      .benefits-section {
        margin: 30px auto;
        padding: 20px 15px 30px 15px;
      }
      
      .benefits-title {
        font-size: 16px;
        padding-left: 1rem;
      }
      
      .benefits-list {
        padding: 0 0 0 1rem;
      }
      
      .benefits-list li {
        font-size: 16px;
        line-height: 1.6;
        padding-left: 18px;
        margin-bottom: 12px;
      }
      
      /* Services section mobile - taille réduite */
      .services-section {
        padding: 30px 0;
        margin-left: 45px;
        margin-right: 45px;
      }
      
      .services-container {
        flex-direction: column;
        gap: 25px;
        padding: 25px 20px;
        width: calc(100% - 40px);
        margin: 0 auto;
        max-width: 350px;
      }
      
      .service-card {
        width: 100%;
        margin-bottom: 20px;
        max-width: 280px;
        margin-top: 25px;
      }
      
      .service-icon {
        width: 65px;
        height: 65px;
        margin-bottom: 15px;
      }
      
      .service-title {
        font-size: 15px;
        letter-spacing: 0.8px;
      }
      
      /* Video section mobile */
      .video-section {
        padding: 40px 0;
      }
      
      .video-title {
        font-size: 24px;
        margin-bottom: 20px;
        padding: 0 20px;
      }
      
      .video-quote-container {
        padding: 0 20px;
        margin: 20px auto 25px;
      }
      
      .video-quote {
        padding-left: 50px;
        max-width: 100%;
      }
      
      .quote-mark-open {
        font-size: 80px;
        left: 0;
        top: -15px;
      }
      
      .quote-vertical-line {
        left: 40px;
      }
      
      .quote-content {
        padding-left: 15px;
      }
      
      .video-description {
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 12px;
      }
      
      .quote-signature {
        font-size: 14px;
        text-align: right;
      }
      
      .video-container {
        padding: 20px;
        margin: 0 15px;
        border-radius: 15px;
      }
      
      .video-container video {
        border-radius: 10px;
      }
      
      /* Footer avec vague sur mobile */
      .wave-footer-transition {
        display: block;
        margin-top: 0;
      }
      
      .wave-footer-image {
        width: 100%;
        height: auto;
        display: block;
        transform: none;
      }
      
      .simplified-footer {
        padding: 20px 0;
        margin-top: -5px;
        background-color: #72717c;
      }
      
      .footer-content {
        padding: 0 20px;
      }
      
      .footer-brand {
        font-size: 20px;
        letter-spacing: 1.5px;
      }
      
      .footer-credits {
        flex-direction: column;
        gap: 5px;
      }
      
      .footer-separator {
        display: none;
      }
      
      .footer-link,
      .footer-agency {
        font-size: 13px;
      }
      
      .footer-copyright {
        font-size: 11px;
      }
      
      /* Masquer toutes les bannières et textes en version mobile */
      .contact-hero-image,
      .prestation-hero-image,
      .excellence-header,
      .about-header,
      .partnership-header,
      .references-header,
      [class*="hero-image"],
      [class*="banner-image"],
      .partnership-description,
      .partnerships-intro {
        display: none !important;
      }

      /* Conteneur des partenaires */
      .partnerships-container {
        margin-top: 70px !important;
        padding: 20px !important;
        width: 100% !important;
      }

      /* Grille des partenaires */
      .partnerships-grid {
        display: flex !important;
        flex-wrap: wrap !important;
        justify-content: center !important;
        gap: 20px !important;
        width: 90% !important;
        margin: 0 auto !important;
      }

      /* Items des partenaires */
      .partnership-item {
        width: calc(50% - 10px) !important;
        margin: 0 !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
      }

      .partnership-item img {
        max-width: 100% !important;
        height: auto !important;
      }

      .about-section,
      .service-section,
      .prestation-content,
      .prestation-show {
        margin-top: 70px !important;
      }

      /* Ajustement pour le premier rond des services */
      .service-section .service-item:first-child {
        margin-top: 20px !important;
      }

      .prestation-hero-content {
        padding: 70px 20px;
      }

      .bio-container,
      .excellence-container,
      .references-container {
        margin-top: 70px !important;
      }

      /* Masquer le texte des partenaires */
      .partnerships-intro {
        display: none !important;
      }

      /* Affichage des partenaires en 2 colonnes */
      .partnerships-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
        padding: 20px !important;
        margin-top: 70px !important;
      }

      .partnership-item {
        width: 100% !important;
        margin: 0 !important;
      }
    }
  </style>
  @if(request()->is('admin*'))
    <script src="{{ asset('js/filament-export-monitor.js') }}" defer></script>
  @endif
  
  <!-- FontAwesome avec chargement asynchrone -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" async></script>
  
  <!-- Styles personnalisés avec preload -->
  <link rel="preload" href="{{ asset('css/styles.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="{{ asset('css/styles.css') }}" rel="stylesheet"></noscript>
  
  @yield('additional_styles')
  
  <!-- Structured Data JSON-LD -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "AMARINTE",
    "description": "Conseil, accompagnement et formation des dirigeants de PME et ETI dans la stratégie internationale",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('images/logoarbre.png') }}",
    "image": "{{ asset('images/logoarbre.png') }}",
    "founder": {
      "@type": "Person",
      "name": "Annick SVAY-DELECROIX",
      "jobTitle": "Consultante en stratégie internationale",
      "telephone": "+33612385389",
      "email": "adelecroix@amarinte.com"
    },
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "28 rue de Fleury",
      "addressLocality": "Fontainebleau",
      "postalCode": "77300",
      "addressCountry": "FR"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+33612385389",
      "email": "adelecroix@amarinte.com",
      "contactType": "customer service",
      "availableLanguage": ["French", "English", "Spanish"]
    },
    "areaServed": {
      "@type": "Country",
      "name": "France"
    },
    "serviceType": ["Conseil en stratégie internationale", "Formation export", "Accompagnement PME ETI"],
    "sameAs": [
      "https://fr.linkedin.com/in/annick-svay-delecroix-6302187a"
    ]
  }
  </script>
</head>
<body class="loading">

  <!-- Loader de chargement de page -->
  <div id="page-loader">
    <div class="loader-medallion">
      <img src="{{ asset('images/logoarbre.webp') }}" alt="AMARINTE">
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar" id="navbar">
    <div class="navbar-wave-image"></div>
    <div class="container navbar-container">
      <a href="{{ route('home') }}" class="navbar-amarinte">
        <img src="{{ asset('images/logobaseline.png') }}" alt="AMARINTE" class="navbar-logo-image">
      </a>
      <div class="navbar-spacer"></div>
      <button class="hamburger" id="hamburger" aria-label="Menu" aria-expanded="false">
        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
        </svg>
      </button>
      <ul class="navbar-menu" id="navbarMenu">
        <li class="navbar-item">
          <a href="{{ route('home') }}" class="navbar-link">Accueil</a>
        </li>
        <li class="navbar-item">
          <div class="nav-item-container">
            <a href="#services" class="navbar-link dropdown-toggle">Nos prestations</a>
            <div class="dropdown-menu">
              @foreach(\App\Models\Prestation::all() as $prestation)
                <a href="{{ route('prestations.public.show', $prestation) }}" class="dropdown-item">{{ $prestation->title }}</a>
              @endforeach
            </div>
          </div>
        </li>
        <li class="navbar-item">
          <div class="nav-item-container">
            <a href="#" class="navbar-link dropdown-toggle">Nous choisir</a>
            <div class="dropdown-menu">
              <a href="{{ route('about.who') }}" class="dropdown-item">Qui sommes-nous ?</a>
              <a href="{{ route('about.excellence') }}" class="dropdown-item">Nos points d'excellence</a>
              <a href="{{ route('about.partnerships') }}" class="dropdown-item">Partenariats</a>
              <a href="{{ route('about.references') }}" class="dropdown-item">Nos références</a>
            </div>
          </div>
        </li>
        <li class="navbar-item">
          <a href="{{ route('contact') }}" class="navbar-link">Contact</a>
        </li>
      </ul>
    </div>
    
    <!-- Hamburger menu mobile -->
    <button class="mobile-hamburger" id="mobileHamburger" aria-label="Menu mobile">
      <span class="hamburger-icon"></span>
    </button>
  </nav>

  <!-- Menu mobile - SIMPLE ET JOLI -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="{{ route('home') }}" class="mobile-menu-item">Accueil</a>
    
    <a href="#" class="mobile-menu-item" onclick="toggleSubmenu('prestations')">
      Nos prestations
    </a>
    <div class="mobile-submenu" id="prestations-submenu">
      @foreach(\App\Models\Prestation::all() as $prestation)
        <a href="{{ route('prestations.public.show', $prestation) }}" class="mobile-menu-item mobile-submenu-item">{{ $prestation->title }}</a>
      @endforeach
    </div>
    
    <a href="#" class="mobile-menu-item" onclick="toggleSubmenu('nous-choisir')">
      Nous choisir
    </a>
    <div class="mobile-submenu" id="nous-choisir-submenu">
      <a href="{{ route('about.who') }}" class="mobile-menu-item mobile-submenu-item">Qui sommes-nous ?</a>
      <a href="{{ route('about.excellence') }}" class="mobile-menu-item mobile-submenu-item">Nos points d'excellence</a>
      <a href="{{ route('about.partnerships') }}" class="mobile-menu-item mobile-submenu-item">Partenariats</a>
      <a href="{{ route('about.references') }}" class="mobile-menu-item mobile-submenu-item">Nos références</a>
    </div>
    
    <a href="{{ route('contact') }}" class="mobile-menu-item">Contact</a>
  </div>


  <!-- Header mobile uniforme pour toutes les pages -->
  <div class="uniform-mobile-header">
    <div class="uniform-mobile-content">
      <div class="mobile-logo-container">
        <img src="{{ asset('images/logoarbre.avif') }}" alt="AMARINTE" class="mobile-hero-logo">
      </div>
      <h1 class="uniform-mobile-title">AMARINTE</h1>
      <p class="uniform-mobile-subtitle">@yield('mobile_subtitle', 'Conseil en stratégie internationale')</p>
    </div>
  </div>

  <!-- Contenu principal -->
  <main>
    @yield('content')
  </main>

  <!-- Footer -->
  @hasSection('footer')
    @yield('footer')
  @else
  <!-- Vague de transition vers le footer -->
  <div class="wave-footer-transition">
    @optimizedImage('images/wave_footer2.png', '', ['class' => 'wave-footer-image'])
  </div>
  
  <footer class="simplified-footer">
    <div class="footer-content">
      <div class="footer-links">
        <div class="footer-brand">AMARINTE</div>
        <div class="footer-credits">
          <div class="footer-links-row">
            <a href="{{ route('mentions-legales') }}" class="footer-link" style="font-style: italic;"><em>Mentions légales</em></a>
            <span class="footer-separator">|</span>
            <a href="https://elmdigitalagency.fr/" target="_blank" class="footer-agency">Site réalisé par ELM DIGITAL AGENCY</a>
          </div>
          <div class="footer-copyright-row">
            <span class="footer-copyright">© {{ date('Y') }} AMARINTE - Tous droits réservés</span>
          </div>
        </div>
      </div>
    </div>
  </footer>
  @endif

  <!-- Scripts critiques inline pour éviter les blocages -->
  <script>
    // Script critique inline pour la navigation et carousel
    document.addEventListener('DOMContentLoaded', function() {
      // Navigation desktop uniquement (mobile supprimée)
      // Code mobile supprimé - navbar masquée sur mobile
      
      // Hamburger menu mobile - AMÉLIORÉ
      const mobileHamburger = document.getElementById('mobileHamburger');
      const mobileMenu = document.getElementById('mobileMenu');
      
      if (mobileHamburger && mobileMenu) {
        // Toggle menu principal
        mobileHamburger.addEventListener('click', function(e) {
          e.stopPropagation();
          const isActive = mobileMenu.classList.contains('active');
          
          console.log('Menu avant toggle:', isActive);
          
          // Toggle menu et hamburger
          mobileMenu.classList.toggle('active');
          mobileHamburger.classList.toggle('active');
          
          console.log('Menu après toggle:', mobileMenu.classList.contains('active'));
          
          // Bloquer/débloquer le scroll
          if (!isActive) {
            document.body.style.overflow = 'hidden';
          } else {
            document.body.style.overflow = '';
            // Fermer tous les sous-menus et leurs flèches
            document.querySelectorAll('.mobile-submenu').forEach(submenu => {
              submenu.classList.remove('active');
            });
            document.querySelectorAll('.mobile-menu-item[onclick]').forEach(toggle => {
              toggle.classList.remove('active');
            });
          }
          
          // Attribut ARIA pour l'accessibilité
          mobileHamburger.setAttribute('aria-expanded', !isActive);
        });
        
        // Fermer le menu en cliquant ailleurs
        document.addEventListener('click', function(e) {
          if (!mobileHamburger.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.remove('active');
            mobileHamburger.classList.remove('active');
            document.body.style.overflow = '';
            mobileHamburger.setAttribute('aria-expanded', 'false');
          }
        });
        
        // Fermer avec Escape
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
            mobileMenu.classList.remove('active');
            mobileHamburger.classList.remove('active');
            document.body.style.overflow = '';
            mobileHamburger.setAttribute('aria-expanded', 'false');
            mobileHamburger.focus(); // Retour au hamburger
          }
        });
        
        // Fermer le menu quand on clique sur un lien simple
        const simpleLinks = mobileMenu.querySelectorAll('.mobile-menu-item:not([onclick]), .mobile-submenu-item');
        simpleLinks.forEach(link => {
          link.addEventListener('click', function() {
            setTimeout(() => {
              mobileMenu.classList.remove('active');
              mobileHamburger.classList.remove('active');
              document.body.style.overflow = '';
              mobileHamburger.setAttribute('aria-expanded', 'false');
            }, 150); // Petit délai pour une meilleure UX
          });
        });
      }
      
      // Carousel critique (optimisé pour LCP)
      const carouselSlides = document.querySelectorAll('.carousel-slide');
      let currentSlide = 0;
      
      function nextSlide() {
        if (carouselSlides.length > 0) {
          carouselSlides[currentSlide].classList.remove('active');
          currentSlide = (currentSlide + 1) % carouselSlides.length;
          carouselSlides[currentSlide].classList.add('active');
        }
      }
      
      // Démarrer le carousel après un délai pour ne pas impacter le LCP
      if (carouselSlides.length > 0) {
        setTimeout(() => {
          setInterval(nextSlide, 5000);
        }, 2000);
      }

      // Gérer le hash #services pour le scroll automatique
      if (window.location.hash === '#services') {
        setTimeout(() => {
          const servicesSection = document.querySelector('.services-section');
          if (servicesSection) {
            servicesSection.scrollIntoView({ 
              behavior: 'smooth',
              block: 'start'
            });
          }
        }, 100);
      }
    });

    // Fonction pour toggle les sous-menus
    function toggleSubmenu(id) {
      const submenu = document.getElementById(id + '-submenu');
      const toggle = document.querySelector(`[onclick="toggleSubmenu('${id}')"]`);
      
      if (submenu && toggle) {
        const isActive = submenu.classList.contains('active');
        
        // Fermer tous les autres sous-menus
        document.querySelectorAll('.mobile-submenu').forEach(otherSubmenu => {
          if (otherSubmenu !== submenu) {
            otherSubmenu.classList.remove('active');
          }
        });
        
        document.querySelectorAll('.mobile-menu-item[onclick]').forEach(otherToggle => {
          if (otherToggle !== toggle) {
            otherToggle.classList.remove('active');
          }
        });
        
        // Toggle le submenu actuel
        submenu.classList.toggle('active');
        toggle.classList.toggle('active');
      }
    }

   
  </script>
  
  <!-- Scripts non-critiques avec defer et chargement conditionnel -->
  <script>
    // Chargement conditionnel des scripts selon la page
    if (document.querySelector('.references-container')) {
      const script = document.createElement('script');
      script.src = '{{ asset("js/references-carousel.js") }}';
      script.defer = true;
      document.head.appendChild(script);
    }
  </script>
  
  <!-- Script du loader de page -->
  <script>
    function hideLoader() {
      const loader = document.getElementById('page-loader');
      const body = document.body;
      
      if (loader) {
        // Ajouter la classe pour déclencher l'animation
        loader.classList.add('loaded');
        body.classList.remove('loading');
        
        // Retirer complètement le loader après l'animation
        setTimeout(function() {
          loader.style.display = 'none';
        }, 800);
      }
    }
    
    // Vérifier si c'est le premier chargement de la session
    const isFirstLoad = !sessionStorage.getItem('hasLoadedBefore');
    
    if (isFirstLoad) {
      // Premier chargement : afficher l'animation
      sessionStorage.setItem('hasLoadedBefore', 'true');
      
      window.addEventListener('load', function() {
        // Attendre 2 secondes après le chargement complet
        setTimeout(hideLoader, 2000);
      });
      
      // Si la page est déjà en cache
      if (document.readyState === 'complete') {
        setTimeout(hideLoader, 2000);
      }
      
      // Sécurité : masquer après 5 secondes maximum
      setTimeout(hideLoader, 5000);
    } else {
      // Pas le premier chargement : masquer immédiatement le loader
      hideLoader();
    }
  </script>
  
  @yield('additional_scripts')
  @livewireScripts
</body>
</html>