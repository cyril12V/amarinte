@extends('layouts.app')

@section('title', 'AMARINTE – Stratégies de croissance internationale')
@section('description', 'AMARINTE conseille, accompagne et forme les dirigeants de PME et ETI dans la stratégie internationale, l\'alignement export et le déploiement à l\'étranger. Expertise en développement international.')
@section('keywords', 'stratégie internationale, conseil export, PME ETI, croissance internationale, développement export, accompagnement international, formation export, Annick SVAY-DELECROIX, consultant international')
@section('og_title', 'AMARINTE – Conseil en stratégie internationale pour PME et ETI')
@section('og_description', 'Expertise en stratégie internationale : conseil, accompagnement et formation pour les dirigeants de PME et ETI. Développez votre croissance à l\'international avec AMARINTE.')
@section('twitter_title', 'AMARINTE – Stratégies de croissance internationale')
@section('twitter_description', 'Conseil, accompagnement et formation des dirigeants de PME et ETI dans leur stratégie internationale.')

@section('content')
  <style>
    .blue-bracket { color: var(--accent-blue); font-weight: 400; }
    @media (max-width: 768px) {
      .bracketed-text-right .desktop-brackets { display: none !important; }
      .highlight-box .highlight-text.desktop-only { display: none !important; }
      .highlight-box .highlight-text.mobile-only { display: block !important; font-weight: 300; }
      .services-section.desktop-only { display: none !important; }
      .services-section.mobile-only { margin-top: -25px; }
    }
  </style>
  <!-- Header mobile spécifique -->
  <div class="mobile-page-header">
    <div class="mobile-medallion">
      <img src="{{ asset('images/logoarbre.avif') }}" alt="AMARINTE">
    </div>
  </div>

  <!-- Hero Carousel -->
  <div class="hero-container">
    <!-- Logo desktop uniquement -->
    <div class="hero-logo desktop-only">
      <img src="{{ asset('images/logoarbre.avif') }}" alt="AMARINTE">
    </div>

    <section class="hero">
      <div class="carousel" id="carousel">
          <div class="carousel-slide active">
              <!-- Image LCP avec priorité haute et formats optimisés -->
              <picture>
                <source srcset="{{ asset('images/carousel_1.webp') }}" type="image/webp">
                <img src="{{ asset('images/carousel_1.png') }}" 
                     alt="Nous aidons les PME et ETI à croître à l'international" 
                     class="carousel-image"
                     fetchpriority="high"
                     decoding="sync">
              </picture>
              <div class="carousel-overlay">
                <p class="carousel-text">Nous aidons les PME et ETI à croître à l'international</p>
              </div>
          </div>
          <div class="carousel-slide">
              <picture>
                <source srcset="{{ asset('images/carousel_5.webp') }}" type="image/webp">
                <img src="{{ asset('images/carousel_5.png') }}" 
                     alt="Nous éclairons les dirigeants dans leur stratégie internationale" 
                     class="carousel-image"
                     loading="lazy">
              </picture>
              <div class="carousel-overlay">
                  <p class="carousel-text">Nous éclairons les dirigeants dans leur stratégie internationale</p>
              </div>
          </div>
          <div class="carousel-slide">
              <picture>
                <source srcset="{{ asset('images/carousel_4.webp') }}" type="image/webp">
                <img src="{{ asset('images/carousel_4.png') }}" 
                     alt="Nous les accompagnons dans le déploiement de cette stratégie" 
                     class="carousel-image"
                     loading="lazy">
              </picture>
              <div class="carousel-overlay">
                  <p class="carousel-text">Nous les accompagnons dans le déploiement de cette stratégie</p>
              </div>
          </div>
          <div class="carousel-slide">
              <picture>
                <source srcset="{{ asset('images/carousel_3.webp') }}" type="image/webp">
                <img src="{{ asset('images/carousel_3.png') }}" 
                     alt="Nous mettons nos clients en relation avec des donneurs d'ordre" 
                     class="carousel-image"
                     loading="lazy">
              </picture>
              <div class="carousel-overlay">
                  <p class="carousel-text">Nous mettons nos clients en relation avec des donneurs d'ordre ou des tiers de confiance, en France et à l'étranger</p>
              </div>
          </div>
          <div class="carousel-slide">
              <picture>
                <source srcset="{{ asset('images/carousel_2.webp') }}" type="image/webp">
                <img src="{{ asset('images/carousel_2.png') }}" 
                     alt="Nous assurons l'ingénierie pédagogique des formations" 
                     class="carousel-image"
                     loading="lazy">
              </picture>
              <div class="carousel-overlay">
                  <p class="carousel-text">Nous assurons l'ingénierie pédagogique des formations et séminaires export</p>
              </div>
          </div>
      </div>
    </section>
  </div>

  <!-- Baseline -->
  <div class="baseline">
    Stratégies pour croître à l'international
  </div>

  <!-- Images sous baseline (mobile uniquement) -->
  <div class="baseline-images mobile-only">
    <img src="{{ asset('images/carousel_1.png') }}" alt="Image 1" class="baseline-image">
    <img src="{{ asset('images/carousel_2.png') }}" alt="Image 2" class="baseline-image">
  </div>

  <!-- Image mobile sous baseline -->
  <div class="prestation-intro-image mobile-only">
    <img src="{{ asset('images/mobile/photoaccueil1.png') }}" alt="Accueil">
  </div>

  <!-- About Section -->
  <section class="about-section">
    <div class="container">
      <div class="left-aligned-text">
        <p class="about-text">
         Bien plus que la croissance sur le marché domestique, le développement international est porteur de complexité, de risques et d'effet systémique sur l'entreprise.
        </p>
      </div>

      <div class="bracketed-text-right">
        <p class="about-text desktop-brackets">
          <span class="bracket-left">&#123;</span>
          Complexité de la distance physique, de l'interculturel ou encore de l'intermédiation locale ; risque issu de l'instabilité pays et du climat des affaires…
          Enfin, effet systémique, sur l'entreprise, de l'adaptation et de l'innovation à marche forcée pour répondre aux nécessités des marchés étrangers.
          <span class="bracket-right">&#125;</span>
        </p>
        <p class="about-text mobile-only">
          <span class="blue-bracket">{</span>
          <em>
            Complexité de la distance physique, de l'interculturel<br>
            ou encore de l'intermédiation locale ;<br>
            risque issu de l'instabilité pays et du climat<br>
            des affaires…<br>
            Enfin, effet systémique sur l'entreprise, de l'adaptation<br>
            et de l'innovation à marche forcée<br>
            pour répondre aux nécessités des marchés étrangers.
          </em>
          <span class="blue-bracket">}</span>
        </p>
      </div>

      <div class="highlight-box">
        <p class="highlight-text desktop-only">
          AMARINTE conseille, accompagne et forme<br>
          les dirigeants de PME et d'ETI<br>
          dans la stratégie internationale,<br>
          l'alignement de l'organisation export<br>
          et le déploiement des opérations à l'étranger.
        </p>
        <p class="highlight-text mobile-only">
          AMARINTE<br>
          conseille, accompagne et forme<br>
          les dirigeants de PME et d’ETI<br>
          dans la stratégie internationale,<br>
          l’alignement de l’organisation export<br>
          et le déploiement des opérations<br>
          à l’étranger.
        </p>
      </div>

      <div class="benefits-section" id="services">
        <p class="benefits-title">Ce faisant, nous vous aidons à :</p>
        <ul class="benefits-list">
          <li> - diversifier à bon escient, sur des projections justes, votre portefeuille pays ;<br>
          - sécuriser vos décisions export, l'établissement du Business plan afférent et sa mise en œuvre ; <br>
          - optimiser la performance de vos collaborateurs export, qu'ils soient dans ou hors de l'entreprise. </li>
        </ul>
      </div>
    </div>
  </section>

    <!-- Section image uniquement mobile -->
    <section class="photo-accueil mobile-only" >
      <img src="{{ asset('images/mobile/photoaccueil2.png') }}" alt="Photo accueil">
    </section>


    <!-- Services Section with 3 buttons (desktop uniquement) -->
    <section class="services-section desktop-only" id="services">
      <div class="container services-container">
        <!-- CONSEIL -->
        <a href="{{ route('prestations.public.show', 1) }}" class="service-card">
          <div class="service-icon conseil">
            <img src="{{ asset('images/conseil_icon.png') }}" alt="Conseil" class="service-img">
          </div>
          <h3 class="service-title">CONSEIL</h3>
        </a>
  
        <!-- PILOTAGE -->
        <a href="{{ route('prestations.public.show', 2) }}" class="service-card">
          <div class="service-icon pilotage">
            <img src="{{ asset('images/pilotage_icon.webp') }}" alt="Pilotage" class="service-img">
          </div>
          <h3 class="service-title">PILOTAGE</h3>
        </a>
  
        <!-- FORMATION -->
        <a href="{{ route('prestations.public.show', 3) }}" class="service-card">
          <div class="service-icon formation">
            <img src="{{ asset('images/formation_icon.png') }}" alt="Formation" class="service-img">
          </div>
          <h3 class="service-title">FORMATION</h3>
        </a>
      </div>
    </section>

  <!-- Video Section -->
  <section class="video-section">
    <div class="container">
      <div class="video-content">
        <div class="video-header">
          <h3 class="video-title">NOUS DECOUVRIR EN VIDEO</h3>
          <div class="video-quote-container">
            <div class="video-quote">
              <span class="quote-mark-open">"</span>
              <div class="quote-vertical-line"></div>
              <div class="quote-content">
                <p class="video-description">
                  On me demande souvent ce qu'il faut entendre par <em>stratégie internationale</em>, ce que je fais et apporte à mes clients. Voici en toute humilité comment j'exerce mon métier.
                </p>
                <p class="quote-signature">Annick SVAY-DELECROIX</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="video-container">
          <!-- Vidéo avec taille réduite -->
          <video id="presentation-video" controls poster="{{ asset('images/miniature_video.webp') }}">
            <source src="{{ asset('videos/Amarinte_VFinale.mov') }}" type="video/mp4">
            Votre navigateur ne supporte pas la lecture de vidéos.
          </video>
        </div>
      </div>
    </div>
  </section>

    <!-- Services Section with 3 buttons (mobile uniquement, après la vidéo) -->
    <section class="services-section mobile-only">
      <div class="container services-container">
        <!-- CONSEIL -->
        <a href="{{ route('prestations.public.show', 1) }}" class="service-card">
          <div class="service-icon conseil">
            <img src="{{ asset('images/conseil_icon.png') }}" alt="Conseil" class="service-img">
          </div>
          <h3 class="service-title">CONSEIL</h3>
        </a>
  
        <!-- PILOTAGE -->
        <a href="{{ route('prestations.public.show', 2) }}" class="service-card">
          <div class="service-icon pilotage">
            <img src="{{ asset('images/pilotage_icon.webp') }}" alt="Pilotage" class="service-img">
          </div>
          <h3 class="service-title">PILOTAGE</h3>
        </a>
  
        <!-- FORMATION -->
        <a href="{{ route('prestations.public.show', 3) }}" class="service-card">
          <div class="service-icon formation">
            <img src="{{ asset('images/formation_icon.png') }}" alt="Formation" class="service-img">
          </div>
          <h3 class="service-title">FORMATION</h3>
        </a>
      </div>
    </section>

 

@endsection