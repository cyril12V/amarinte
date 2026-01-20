@extends('layouts.app')

@section('title', 'Partenariats - AMARINTE')
@section('mobile_subtitle', 'Partenariats')

@section('footer')


@section('additional_styles')
<style>
    /* Variables */
    :root {
        --primary: #5c9bd6;
        --secondary: #44aa00;
        --third: #7f7f7f;
        --primary-light: rgba(92, 155, 214, 0.1);
        --secondary-light: rgba(68, 170, 0, 0.1);
        --third-light: rgba(127, 127, 127, 0.1);
        --dark: #2d3748;
        --text: #4a5568;
        --light-text: #72717c;
        --lightest: #f8f9fb;
        --white: #ffffff;
        --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.05);
        --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.05);
        --transition: all 0.4s cubic-bezier(0.215, 0.61, 0.355, 1);
        --radius-sm: 6px;
        --radius-md: 12px;
        --radius-lg: 24px;
        --radius-full: 9999px;
    }

    /* Style épuré et minimaliste avec typographie légère */
    body {
        overflow-x: hidden;
        background-color: var(--lightest);
        font-family: 'Jost', sans-serif;
        color: var(--text);
        line-height: 1.7;
    }
    
    /* Header avec design immersif revu */
    .excellence-header {
        width: 100%;
        position: relative;
        margin-top: 65px;
    }

    .header-pattern {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.6;
    }

    .header-content {
        width: 100%;
        height: 49vh;
        background-image: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.5)), url('../images/partenariats.webp');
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
    
    /* Header mobile spécifique */
    .mobile-page-header {
        display: none;
        background: linear-gradient(135deg, #72717c 0%, #5c9bd6 100%);
        padding: 30px 20px;
        text-align: center;
        position: relative;
        margin-top: 50px;
        min-height: 100px;
        justify-content: center;
        align-items: center;
    }
    
    .mobile-page-title {
        font-family: 'AUDREY', 'Jost', sans-serif;
        font-size: 22px;
        color: white;
        font-weight: 300;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin: 0;
        text-shadow: 0 2px 8px rgba(0,0,0,0.4);
    }

    /* Image intro prestation - cachée sur desktop */
    .prestation-intro-image.mobile-only {
        display: none;
    }

    /* Règles d'affichage desktop/mobile */
    .mobile-only {
        display: none;
    }

    /* Adaptation mobile */
    @media (max-width: 768px) {
        .mobile-page-header {
            display: flex !important;
        }
        
        /* Masquer le header desktop sur mobile */
        .partnership-header,
        .excellence-header {
            display: none !important;
        }
        
        /* Améliorer l'affichage mobile des partenaires */
        .partners-section {
            padding: 3rem 0;
        }
        
        .partners-container {
            padding: 0 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .partners-title {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            margin-left: 0;
            transform: none;
            text-align: center;
        }
        
        .partners-grid {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
            max-width: 200px;
            margin: 0 auto;
            padding: 0;
            align-items: center;
            width: auto;
        }
        
        .partner-item {
            width: 180px;
            height: 160px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            margin: 0;
        }
        
        .partner-logo {
            width: 100px;
            height: 60px;
            margin-bottom: 0.8rem;
        }
        
        .partner-name {
            font-size: 0.9rem;
            font-weight: 400;
            line-height: 1.3;
        }
        
        .header-content {
            height: 25vh;
            background-size: cover !important;
            background-position: center !important;
        }
        
        .header-title {
            font-size: 22px;
            padding: 20px;
        }

        /* Image intro prestation - visible sur mobile */
        .prestation-intro-image.mobile-only {
            display: block;
            width: 100%;
            max-width: 100%;
            margin: 0 auto 20px auto;
            overflow: hidden;
        }
        
        .prestation-intro-image.mobile-only img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }
        
        .mobile-only {
            display: block !important;
        }
    }

   
    
    /* Section introduction */
    .intro-section {
        padding: 5rem 0;
        background-color: var(--white);
        position: relative;
    }
    
    .section-accent {
        position: absolute;
        font-family: 'Jost', sans-serif;
        font-weight: 200; /* EXTRA LIGHT */
        font-size: 10rem;
        color: rgba(92, 155, 214, 0.03);
        z-index: 1;
        user-select: none;
        pointer-events: none;
    }
    
    .accent-intro {
        top: 50%;
        left: 5%;
        transform: translateY(-50%);
    }
    
    .intro-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 3rem;
        position: relative;
        z-index: 2;
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }
    
    .intro-content {
        text-align: center;
        position: relative;
    }
    
    .intro-subtitle {
        font-family: 'Jost', sans-serif;
        font-weight: 300;
        font-size: 1.6rem;
        color: var(--primary);
        margin-bottom: 2rem;
        letter-spacing: 0.5px;
    }
    
    .intro-text {
        font-family: 'Jost', sans-serif;
        font-weight: 300;
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--light-text);
        max-width: 800px;
        margin: 0 auto;
    }
    
    .intro-text p {
        margin-bottom: 1.5rem;
    }
    
    .intro-text p:last-child {
        margin-bottom: 0;
    }
    
    /* Section partenaires */
    .partners-section {
        background-color: var(--lightest);
        padding: 5rem 0;
        position: relative;
        overflow: hidden;
    }
    
    .accent-partners {
        top: 4rem;
        right: 5%;
    }
    
    .partners-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        position: relative;
        z-index: 2;
    }
    
    .partners-title {
        font-family: 'Jost', sans-serif;
        font-weight: 300;
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 3rem;
        text-align: center;
        position: relative;
        display: inline-block;
        margin-left: 50%;
        transform: translateX(-50%);
        letter-spacing: 1px;
        opacity: 1;
    }
    
    .partners-title::before {
        content: '';
        position: absolute;
        width: 60px;
        height: 1px;
        background-color: rgba(114, 113, 124, 0.3);
        top: 50%;
        right: calc(100% + 20px);
    }
    
    .partners-title::after {
        content: '';
        position: absolute;
        width: 60px;
        height: 1px;
        background-color: rgba(114, 113, 124, 0.3);
        top: 50%;
        left: calc(100% + 20px);
    }

    /* Styles pour le texte introductif */
    .partners-intro {
        max-width: 800px;
        margin: 0 auto 3rem;
        text-align: left;
        padding: 0 2rem;
    }

    .partners-intro p {
        margin-bottom: 0;
        font-style: normal;
        font-size: 19px;
        font-family: 'Jost', sans-serif;
        font-weight: 300;
        color: #333;
        position: relative;
        padding-left: 1.9rem;
        margin-left: -3%;
    }
    
    .partners-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 160px));
        gap: 3.5rem;
        max-width: 1000px;
        margin: 0 auto;
        justify-content: center;
        align-items: start;
    }
    
    .partner-item {
        background-color: var(--white);
        border-radius: var(--radius-md);
        padding: 1.2rem;
        box-shadow: var(--shadow-md);
        transition: transform 0.4s ease, box-shadow 0.4s ease, opacity 0.8s ease;
        position: relative;
        opacity: 1;
        transform: translateY(0);
        border: 1px solid rgba(0, 0, 0, 0.03);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        width: 160px;
        height: 150px;
        flex-shrink: 0;
    }
    
    .partner-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background-color: var(--primary);
        transition: var(--transition);
    }
    
    .partner-item:nth-child(3n+2)::before {
        background-color: var(--secondary);
    }
    
    .partner-item:nth-child(3n+3)::before {
        background-color: var(--third);
    }
    
    .partner-item:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }
    
    .partner-item:hover::before {
        height: 8px;
    }
    
    .partner-logo {
        width: 100px;
        height: 70px;
        object-fit: contain;
        margin-bottom: 0.5rem;
        transition: transform 0.3s ease;
        filter: grayscale(60%);
    }
    
    .partner-item:hover .partner-logo {
        transform: scale(1.05);
        filter: grayscale(0%);
    }
    
    .partner-name {
        font-family: 'Jost', sans-serif;
        font-weight: 300;
        font-size: 0.9rem;
        color: var(--dark);
        margin-top: 0.5rem;
    }
    
    /* Animations */
    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }
    
    @keyframes cardAppear {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Scroll Indicator */
    .scroll-indicator {
        position: fixed;
        bottom: 3rem;
        right: 3rem;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--white);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.5s ease, transform 0.5s ease;
        cursor: pointer;
    }
    
    .scroll-indicator.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    .scroll-indicator .arrow {
        width: 12px;
        height: 12px;
        border-right: 2px solid var(--light-text);
        border-bottom: 2px solid var(--light-text);
        transform: rotate(45deg);
        margin-top: -6px;
        transition: transform 0.3s ease;
    }
    
    .scroll-indicator:hover .arrow {
        transform: rotate(45deg) scale(1.2);
    }
    
    .scroll-indicator.up .arrow {
        transform: rotate(-135deg);
        margin-top: 6px;
    }
    
    .scroll-indicator.up:hover .arrow {
        transform: rotate(-135deg) scale(1.2);
    }
    
    /* Responsive */
    @media (max-width: 1200px) {
        .partners-grid {
            grid-template-columns: repeat(auto-fit, minmax(160px, 160px));
            gap: 2rem;
            max-width: 800px;
        }
        
        .partner-item {
            width: 160px;
        }
        
        .section-accent {
            font-size: 8rem;
        }
    }
    
    @media (max-width: 992px) {
        .excellence-header {
            height: 350px;
        }
        
        .header-title {
            font-size: 3rem;
        }
        
        .partners-grid {
            grid-template-columns: repeat(auto-fit, minmax(160px, 160px));
            gap: 1.5rem;
            max-width: 650px;
        }
        
        .partner-item {
            width: 160px;
            height: 140px;
            padding: 1.2rem;
        }
        
        .partner-logo {
            width: 100px;
            height: 70px;
        }
        
        .intro-section, .partners-section {
            padding: 4rem 0;
        }
        
        .accent-intro, .accent-partners {
            display: none;
        }
    }
    
    @media (max-width: 768px) {
        .excellence-header {
            height: 300px;
        }
        
        .header-title {
            font-size: 2.5rem;
        }
        
        .intro-section, .partners-section {
            padding: 3.5rem 0;
        }
        
        .intro-subtitle {
            font-size: 1.4rem;
        }
        
        .partners-title {
            font-size: 2rem;
        }
        
        .intro-container, .partners-container {
            padding: 0 1rem;
        }
        
        .partners-grid {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            max-width: 200px;
            margin: 0 auto;
            align-items: center;
        }
        
        .partner-item {
            width: 180px;
            height: 140px;
            padding: 1.5rem;
        }
        
        .partner-logo {
            width: 90px;
            height: 70px;
        }
        
        .partners-title::before,
        .partners-title::after {
            width: 40px;
        }
        
        .partner-name {
            font-size: 0.9rem;
        }
        
        .scroll-indicator {
            bottom: 2rem;
            right: 2rem;
        }
        .partners-intro {
    max-width: 800px;
    margin: 0 auto 3rem;
    text-align: left;
    padding: 0 2rem;
    line-height: 1.4;
        }
    }
    
    @media (max-width: 576px) {
        .header-title {
            font-size: 2rem;
        }
        
        .intro-section, .partners-section {
            padding: 3rem 0;
        }
        
        .partners-title::before,
        .partners-title::after {
            display: none;
        }
        
        .partners-container {
            padding: 0 1rem;
        }
        
        .partners-grid {
            display: flex;
            flex-direction: column;
            gap: 1.8rem;
            max-width: 180px;
            margin: 0 auto;
            align-items: center;
        }
        
        .partner-item {
            width: 160px;
            height: 130px;
            padding: 1rem;
        }
        
        .partner-logo {
            width: 80px;
            height: 60px;
        }
        
        .partner-name {
            font-size: 0.8rem;
        }
        .partners-intro {
    max-width: 800px;
    margin: 0 auto 3rem;
    text-align: left;
    padding: 0 2rem;
    line-height: 1.4;
        }
        
        .partners-intro p {
            margin-bottom: 0;
            font-style: normal;
            font-size: 15px;
            line-height: 1.4;
            font-family: 'Jost', sans-serif;
            font-weight: 300;
            color: #333;
            position: relative;
            padding-left: 1.9rem;
            margin-left: -9%;
        }
    }
</style>
@endsection

@section('additional_scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const introContainer = document.querySelector('.intro-container');
        const partnerItems = document.querySelectorAll('.partner-item');
        
        // Animation au défilement
        function animateOnScroll() {
            // Animation pour l'intro
            const introRect = introContainer.getBoundingClientRect();
            const windowHeight = window.innerHeight || document.documentElement.clientHeight;
            const introVisible = introRect.top <= windowHeight * 0.8 && introRect.bottom >= 0;
            
            if (introVisible) {
                introContainer.style.opacity = "1";
                introContainer.style.transform = "translateY(0)";
            } else {
                // Réinitialiser l'animation si l'élément n'est plus visible
                if (introRect.top > windowHeight) {
                    introContainer.style.opacity = "0";
                    introContainer.style.transform = "translateY(40px)";
                }
            }
            
            // Animation pour les partenaires
            partnerItems.forEach((item, index) => {
                const rect = item.getBoundingClientRect();
                const partnerVisible = rect.top <= windowHeight * 0.85 && rect.bottom >= 0;
                
                if (partnerVisible) {
                    setTimeout(() => {
                        item.style.opacity = "1";
                        item.style.transform = "translateY(0)";
                    }, index * 100);
                } else {
                    // Réinitialiser l'animation si l'élément n'est plus visible
                    if (rect.top > windowHeight) {
                        item.style.opacity = "0";
                        item.style.transform = "translateY(40px)";
                    }
                }
            });
        }
        
        // Gérer l'indicateur de défilement
        function handleScrollIndicator() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight;
            const clientHeight = document.documentElement.clientHeight;
            const scrollIndicator = document.querySelector('.scroll-indicator');
            
            if (scrollTop > 300) {
                scrollIndicator.classList.add('visible');
                
                // Si près du bas de la page, changer la direction de la flèche
                if (scrollTop + clientHeight >= scrollHeight - 300) {
                    scrollIndicator.classList.add('up');
                } else {
                    scrollIndicator.classList.remove('up');
                }
            } else {
                scrollIndicator.classList.remove('visible');
            }
        }
        
        // Effet de hover pour les cartes
        partnerItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.zIndex = "10";
            });
            
            item.addEventListener('mouseleave', function() {
                setTimeout(() => {
                    this.style.zIndex = "2";
                }, 300);
            });
        });
        
        // Scroll doux pour l'indicateur de défilement
        document.querySelector('.scroll-indicator').addEventListener('click', function() {
            if (this.classList.contains('up')) {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            } else {
                window.scrollTo({
                    top: document.documentElement.scrollHeight,
                    behavior: 'smooth'
                });
            }
        });
        
        // Initialiser les animations
        animateOnScroll();
        handleScrollIndicator();
        
        // Déclencher les animations au scroll
        window.addEventListener('scroll', function() {
            animateOnScroll();
            handleScrollIndicator();
        });
    });
</script>
@endsection

@section('content')
<!-- Header mobile spécifique -->
<div class="mobile-page-header">
    <h1 class="mobile-page-title">{{ $partnershipIntro ? $partnershipIntro->title : 'Partenariats' }}</h1>
</div>

<!-- Header -->
<header class="excellence-header">
    <div class="header-pattern"></div>
    <div class="header-content">
        <h1 class="header-title">{{ $partnershipIntro ? $partnershipIntro->title : 'Partenariats' }}</h1>
    </div>
</header>

<!-- Image mobile sous header -->
<div class="prestation-intro-image mobile-only">
    <img src="{{ asset('images/mobile/partenariats.png') }}" alt="Partenariats">
</div>

<!-- Section partenaires -->
<section class="partners-section">
    <div class="section-accent accent-partners">RÉSEAU</div>
    
    <div class="partners-container">
        <!-- Texte introductif -->
        <div class="partners-intro">
            @if($partnershipIntro)
                <p>{{ $partnershipIntro->content }}</p>
            @else
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
            @endif
        </div>
        
        <div class="partners-grid">
            @if($partnerships->count() > 0)
                @foreach($partnerships as $partnership)
                <div class="partner-item">
                    @if($partnership->logo)
                        <img src="{{ asset('storage/' . $partnership->logo) }}" alt="{{ $partnership->name }}" class="partner-logo">
                    @else
                        <div style="width: 180px; height: 120px; display: flex; align-items: center; justify-content: center; background-color: #f5f7f9; margin-bottom: 1rem;">
                            <span style="color: #999;">Logo</span>
                        </div>
                    @endif
                    <div class="partner-name">{{ $partnership->name }}</div>
                </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 40px; color: #999;">
                    <p>Aucun partenaire actif trouvé dans la base de données.</p>
                    <p><small>Vérifiez que des partenaires sont créés et actifs dans l'administration.</small></p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Indicateur de défilement -->
<div class="scroll-indicator">
    <div class="arrow"></div>
</div>
@endsection 