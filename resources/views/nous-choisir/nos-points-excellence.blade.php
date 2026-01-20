@extends('layouts.app')

@section('title', 'Nos points d\'excellence - AMARINTE | Expertise en stratégie internationale')
@section('description', 'Découvrez les points d\'excellence d\'AMARINTE : expertise approfondie, réactivité maximale, solutions sur mesure, accompagnement continu, innovation et réseau international pour votre développement export.')
@section('keywords', 'points excellence AMARINTE, expertise internationale, conseil export, innovation, accompagnement continu, solutions sur mesure, réseau international, PME ETI')
@section('og_title', 'Points d\'excellence AMARINTE - Expertise en stratégie internationale')
@section('og_description', 'Expertise approfondie, réactivité maximale et solutions sur mesure : découvrez pourquoi choisir AMARINTE pour votre développement international.')
@section('twitter_title', 'Points d\'excellence AMARINTE')
@section('twitter_description', 'Expertise en stratégie internationale : solutions sur mesure, accompagnement continu et réseau international pour votre croissance export.')
@section('mobile_subtitle', 'Nos points d\'excellence')

@section('footer')


@section('additional_styles')
<style>
    /* Design modernisé pour la page d'excellence avec palette de couleurs raffinée */
    :root {
        --primary: #5c9bd6;
        --secondary: #44aa00;
        --third: #7f7f7f;
        --primary-light: rgba(92, 155, 214, 0.1);
        --secondary-light: rgba(68, 170, 0, 0.1);
        --third-light: rgba(127, 127, 127, 0.1);
        --dark: #2d3748;
        --text: #4a5568;
        --light-text: #7f7f7f;
        --lightest: #f7fafc;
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

    

    .header-pattern img {
        max-width: 100%;
        max-height: 100%;
    }

    .header-content {
        width: 100%;
        height: 40vh;
        background-image: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url('../images/nos_points_excellence.webp');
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
    
    /* Section principale redesignée */
    .excellence-main {
        position: relative;
        padding: 5rem 0;
        background-color: var(--lightest);
    }
    
    .excellence-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    
    /* Grille optimisée pour les points d'excellence - 3 colonnes */
    .excellence-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 3rem;
        margin-top: 1rem;
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    /* Carte avec design amélioré pour chaque point d'excellence */
    .excellence-item {
        position: relative;
        background: var(--white);
        border-radius: var(--radius-md);
        padding: 2.5rem;
        box-shadow: var(--shadow-md);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        z-index: 2;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.03);
        animation: cardAppear 0.6s ease forwards;
        opacity: 1;
        transform: translateY(0);
    }
    
    .excellence-item:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }
    
    /* Animation d'apparition des cartes par rangée */
    .excellence-item:nth-child(1) { animation-delay: 0.1s; }
    .excellence-item:nth-child(2) { animation-delay: 0.2s; }
    .excellence-item:nth-child(3) { animation-delay: 0.3s; }
    
    /* Accent de couleur dynamique */
    .excellence-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background-color: var(--primary);
        transition: var(--transition);
    }
    
    .excellence-item:nth-child(even)::before {
        background-color: var(--secondary);
    }
    
    .excellence-item:nth-child(3n)::before {
        background-color: var(--third);
    }
    
    .excellence-item:hover::before {
        height: 8px;
    }
    
    /* Motif de fond subtil */
    .excellence-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        width: 60%;
        height: 60%;
        background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5z' fill='%233a7bd5' fill-opacity='0.025' fill-rule='evenodd'/%3E%3C/svg%3E");
        background-size: 120%;
        background-position: bottom right;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.5s ease;
    }
    
    .excellence-item:hover::after {
        opacity: 1;
    }
    
    /* Icône avec animation plus légère */
    .excellence-icon {
        position: relative;
        width: 80px;
        height: 80px;
        margin-bottom: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: white;
        border-radius: 50%;
        border: 4px solid var(--accent-blue);
        box-shadow: 0 4px 15px rgba(92, 155, 214, 0.2);
        transition: all 0.3s ease;
    }
    
    .excellence-item:nth-child(even) .excellence-icon {
        background-color: white;
        border: 4px solid var(--accent-blue);
    }
    
    .excellence-item:nth-child(3n) .excellence-icon {
        background-color: white;
        border: 4px solid var(--accent-blue);
    }
    
    .excellence-item:hover .excellence-icon {
        transform: scale(1.05);
    }
    
    /* Animation d'apparition pour l'icône */
    .excellence-icon::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: var(--radius-full);
        background-color: var(--primary);
        opacity: 0;
        z-index: -1;
        transition: var(--transition);
        transform: scale(0.8);
    }
    
    .excellence-item:nth-child(even) .excellence-icon::before {
        background-color: var(--secondary);
    }
    
    .excellence-item:nth-child(3n) .excellence-icon::before {
        background-color: var(--third);
    }
    
    .excellence-item:hover .excellence-icon::before {
        opacity: 0.1;
        transform: scale(1.2);
    }
    
    .excellence-icon svg {
        width: 38px;
        height: 38px;
        fill: var(--primary);
        transition: var(--transition);
    }
    
    .excellence-icon img {
        width: 50px;
        height: 50px;
        object-fit: contain;
        transition: var(--transition);
        position: relative;
        z-index: 2;
    }
    
    .excellence-item:nth-child(even) .excellence-icon svg {
        fill: var(--secondary);
    }
    
    .excellence-item:nth-child(3n) .excellence-icon svg {
        fill: var(--third);
    }
    
    .excellence-item:hover .excellence-icon svg {
        transform: scale(1.1);
    }
    
    /* Style de titre amélioré */
    .excellence-title {
    font-family: 'Jost', sans-serif;
    font-weight: 300;
    font-size: 1.6rem;
    color: var(--dark);
    position: relative;
    letter-spacing: 1px;
    }
    
    .excellence-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 40px;
        height: 2px;
        background-color: var(--primary);
        border-radius: var(--radius-full);
        transition: var(--transition);
    }
    
    .excellence-item:nth-child(even) .excellence-title::after {
        background-color: var(--secondary);
    }
    
    .excellence-item:nth-child(3n) .excellence-title::after {
        background-color: var(--third);
    }
    
    .excellence-item:hover .excellence-title::after {
        width: 80px;
    }
    
    /* Texte descriptif optimisé */
    .excellence-text {
        font-size: 19px;
        line-height: 1.7;
        color: var(--light-text);
    }

    
    /* Animations améliorées */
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
    
    /* Design responsive soigné */
    @media (max-width: 1200px) {
        .excellence-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }
    }
    
    @media (max-width: 992px) {
        .header-title {
            font-size: 3rem;
        }
        
        .excellence-item {
            padding: 2rem;
        }
        
        .excellence-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .excellence-text {
        font-size: 15px;
        line-height: 1.4;
        color: var(--light-text);
    }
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

    @media (max-width: 768px) {
        .mobile-page-header {
            display: flex !important;
        }
        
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
        
        .navbar {
            left: 0;
            height: 60px;
            background: #72717c;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        /* Masquer le header desktop sur mobile */
        .excellence-header {
            display: none !important;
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
        
        .excellence-main {
            padding: 0;
            position: static;
        }
        
        .excellence-container {
            padding: 30px 15px;
            margin-top: 0;
            position: static;
            z-index: auto;
        }
        
        .excellence-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            margin-top: 0;
        }
        
        .excellence-item {
            padding: 25px 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
        }
        
        .excellence-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 60%;
            height: 60%;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5z' fill='%233a7bd5' fill-opacity='0.025' fill-rule='evenodd'/%3E%3C/svg%3E");
            background-size: 120%;
            background-position: bottom right;
            z-index: 0;
            opacity: 1;
            pointer-events: none;
        }
        
        .excellence-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }
        
        .excellence-icon {
            width: 70px;
            height: 70px;
            margin-bottom: 8px;
        }
        
        .excellence-icon svg {
            width: 30px;
            height: 30px;
        }
        
        .excellence-icon img {
            width: 40px;
            height: 40px;
        }
        
        .excellence-title {
            font-family: 'Jost', sans-serif;
            font-weight: 300;
            color: var(--dark);
            position: relative;
            letter-spacing: 1px;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        
        .excellence-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--accent-blue);
            border-radius: 2px;
        }
        
          .excellence-text {
        font-size: 15px;
        line-height: 1.4;
        color: var(--light-text);
    }
    }
    
    @media (max-width: 480px) {
        .excellence-main::after {
            font-size: 20px;
            letter-spacing: 1.5px;
        }
        
        .excellence-container {
            padding: 0 12px;
            margin-top: -140px;
        }
        
        .excellence-item {
            padding: 20px 15px;
        }
        
        .excellence-icon {
            width: 60px;
            height: 60px;
        }
        
        .excellence-icon svg {
            width: 26px;
            height: 26px;
        }
        
        .excellence-icon img {
            width: 35px;
            height: 35px;
        }
        
        .excellence-title {
            font-family: 'Jost', sans-serif;
            font-weight: 300;
            color: var(--dark);
            position: relative;
            letter-spacing: 1px;
        }
        
        .excellence-text {
            font-size: 13px;
        }
    }
</style>
@endsection

@section('additional_scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ajouter des animations subties lors du survol
        const excellenceItems = document.querySelectorAll('.excellence-item');
        
        // Effet d'élévation progressive au survol
        excellenceItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.zIndex = "10";
            });
            
            item.addEventListener('mouseleave', function() {
                setTimeout(() => {
                    this.style.zIndex = "2";
                }, 300);
            });
        });
        
        // Animation au scroll pour les éléments hors écran
        const animateOnScroll = () => {
            excellenceItems.forEach(item => {
                const rect = item.getBoundingClientRect();
                const windowHeight = window.innerHeight || document.documentElement.clientHeight;
                
                // Si l'élément est entré dans la zone visible
                if (rect.top <= windowHeight * 0.9 && rect.bottom >= 0) {
                    item.style.opacity = "1";
                    item.style.transform = "translateY(0)";
                }
            });
        };
        
        // Déclencher au scroll avec throttling pour les performances
        let scrollTimeout;
        window.addEventListener('scroll', function() {
            if (!scrollTimeout) {
                scrollTimeout = setTimeout(() => {
                    animateOnScroll();
                    scrollTimeout = null;
                }, 50);
            }
        });
    });
</script>
@endsection

@section('content')
<!-- Header mobile spécifique -->
<div class="mobile-page-header">
    <h1 class="mobile-page-title">Nos points d'excellence</h1>
</div>

<!-- Header -->
<header class="excellence-header">
    <div class="header-pattern"></div>
    <div class="header-content">
        <h1 class="header-title">Nos points d'excellence</h1>
    </div>
</header>

<!-- Image mobile sous header -->
<div class="prestation-intro-image mobile-only">
    <img src="{{ asset('images/mobile/nospointsdexcellence.png') }}" alt="Nos points d'excellence">
</div>

<!-- Section principale avec cartes dynamiques -->
<section class="excellence-main">
    <div class="excellence-container">
        <div class="excellence-grid">
            @forelse($excellences as $excellence)
            <!-- Point d'excellence : {{ $excellence->title }} -->
            <div class="excellence-item">
                <div class="excellence-icon">
                    @if($excellence->icon && str_starts_with($excellence->icon, 'pointexcellence/'))
                        <img src="{{ asset('images/' . $excellence->icon) }}" alt="{{ $excellence->title }}">
                    @elseif($excellence->icon)
                        <img src="{{ asset('storage/' . $excellence->icon) }}" alt="{{ $excellence->title }}">
                    @else
                        <img src="{{ asset('images/pointexcellence/profondeur_de_champ.png') }}" alt="{{ $excellence->title }}">
                    @endif
                </div>
                <h3 class="excellence-title">{{ $excellence->title }}</h3>
                <p class="excellence-text">{{ $excellence->description }}</p>
            </div>
            @empty
            <!-- Points d'excellence par défaut si aucun n'est trouvé dans la base de données -->
            <div class="excellence-item">
                <div class="excellence-icon">
                    <img src="{{ asset('images/pointexcellence/profondeur_de_champ.png') }}" alt="Profondeur de champ">
                </div>
                <h3 class="excellence-title">Profondeur de champ</h3>
                <p class="excellence-text">Notre équipe pluridisciplinaire possède une connaissance inégalée des marchés internationaux et des dynamiques transculturelles. Nous apportons des insights stratégiques qui vous permettent de prendre des décisions éclairées et optimales pour votre développement.</p>
            </div>
            
            <div class="excellence-item">
                <div class="excellence-icon">
                    <img src="{{ asset('images/pointexcellence/solutions_actionnables.png') }}" alt="Solutions actionnables">
                </div>
                <h3 class="excellence-title">Solutions actionnables</h3>
                <p class="excellence-text">Chaque entreprise est unique, c'est pourquoi nous concevons des stratégies personnalisées qui s'alignent parfaitement avec vos objectifs et votre culture d'entreprise. Nos approches sur mesure garantissent une mise en œuvre efficace et des résultats tangibles.</p>
            </div>
            
            <div class="excellence-item">
                <div class="excellence-icon">
                    <img src="{{ asset('images/pointexcellence/r&d_permanente.png') }}" alt="R&D permanente">
                </div>
                <h3 class="excellence-title">R&D permanente</h3>
                <p class="excellence-text">Nous investissons continuellement dans la recherche et le développement de nouvelles méthodologies. Notre veille active des tendances internationales nous permet de vous proposer des solutions innovantes et adaptées aux évolutions du marché.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

@endsection