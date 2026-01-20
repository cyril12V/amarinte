@extends('layouts.app')

@section('title', $prestation->title . ' - AMARINTE')
@section('mobile_subtitle', $prestation->title)

@section('content')
<!-- Header mobile spécifique -->
<div class="mobile-page-header">
    <h1 class="mobile-page-title">{{ $prestation->title }}</h1>
</div>

<!-- Image sous header pour prestation 1 (mobile uniquement) -->
@if($prestation->id == 1)
<div class="prestation-intro-image mobile-only">
    <img src="{{ asset('images/mobile/photopresta1.png') }}" alt="Conseil">
</div>
@endif

<!-- Image sous header pour prestation 2 (mobile uniquement) -->
@if($prestation->id == 2)
<div class="prestation-intro-image mobile-only">
    <img src="{{ asset('images/mobile/photopresta2.png') }}" alt="Pilotage">
</div>
@endif

@if($prestation->id == 3)
<div class="prestation-intro-image mobile-only">
    <img src="{{ asset('images/mobile/photopresta3.png') }}" alt="Formation">
</div>
@endif

<div class="prestation-hero">
    <div class="prestation-hero-image">
    </div>
    <div class="prestation-hero-content">
        <h1 class="prestation-hero-title">{{ $prestation->title }}</h1>
        <div class="prestation-description">
            <p>{!! nl2br(e($prestation->description)) !!}</p>
        </div>
        
        @if($prestation->id == 3)
        <div class="bracketed-text-formation">
            <div class="formation-text">
                <span class="bracket-left">{</span>
                <!-- Version desktop avec brackets -->
                <p class="formation-credentials desktop-only">
                    - 6 années d'enseignement plein temps et mi-temps auprès des étudiants, en lycée,<br>
                    à l'université comme Maître de Conférences Associé, et en écoles de commerce<br>
                    - session suivie de 'formation de formateur'<br>
                    - nombreuses conférences données auprès de chefs d'entreprise<br>
                    - ingénierie pédagogique et animation de séminaires auprès d'une fédération<br>
                    pendant 9 ans<br>
                    - animation de séminaires de direction, sur la stratégie internationale de l'entreprise.
                </p>
                <!-- Version mobile avec brackets bleus dans le texte -->
                <p class="formation-credentials mobile-only">
                    <span class="blue-bracket">{</span> - 6 années d'enseignement plein temps et mi-temps auprès des étudiants, en lycée,<br>
                    à l'université comme Maître de Conférences Associé, et en écoles de commerce<br>
                    - session suivie de 'formation de formateur'<br>
                    - nombreuses conférences données auprès de chefs d'entreprise<br>
                    - ingénierie pédagogique et animation de séminaires auprès d'une fédération<br>
                    pendant 9 ans<br>
                    - animation de séminaires de direction, sur la stratégie internationale de l'entreprise. <span class="blue-bracket">}</span>
                </p>
                <span class="bracket-right">}</span>
            </div>
        </div>
        @endif
        <div class="prestation-schema-container">
            <div class="prestation-image schema-{{ $prestation->id }}">
                @if($prestation->id == 1)
                    <img src="{{ asset('storage/'.$prestation->middle_image) }}" alt="{{ $prestation->title }}" class="schema-desktop">
                    <img src="{{ asset('images/mobile/prestation1.png') }}" alt="{{ $prestation->title }}" class="schema-mobile">
                @elseif($prestation->id == 2)
                    <img src="{{ asset('storage/'.$prestation->middle_image) }}" alt="{{ $prestation->title }}" class="schema-desktop">
                    <img src="{{ asset('images/mobile/prestation2-1.png') }}" alt="{{ $prestation->title }} - Part 1" class="schema-mobile">
                    <br>
                    <img src="{{ asset('images/mobile/prestation2-2.png') }}" alt="{{ $prestation->title }} - Part 2" class="schema-mobile">
                @elseif($prestation->id == 3)
                    <img src="{{ asset('storage/'.$prestation->middle_image) }}" alt="{{ $prestation->title }}" class="schema-desktop">
                    <img src="{{ asset('images/mobile/prestation3-1.png') }}" alt="{{ $prestation->title }} - Part 1" class="schema-mobile">
                    <br>
                    <img src="{{ asset('images/mobile/prestation3-2.png') }}" alt="{{ $prestation->title }} - Part 2" class="schema-mobile">
                    <br>
                    <img src="{{ asset('images/mobile/prestation3-3.png') }}" alt="{{ $prestation->title }} - Part 3" class="schema-mobile">
                @else
                    <img src="{{ asset('storage/'.$prestation->middle_image) }}" alt="{{ $prestation->title }}">
                @endif
            </div>
        </div>
        
        @if($prestation->id == 1)
        <div class="confrontation-block">
            <p class="confrontation-text">
                La confrontation de ces réalités peut déboucher sur :<br>
                - une scénarisation des options stratégiques<br>
                - des recommandations à plusieurs niveaux (stratégique, marketing, logistique, organisationnel…)<br>
                - un plan d'action, un chiffrage prévisionnel, etc.
            </p>
        </div>
        @endif
        
        <div class="format-box">
            <div class="format-title-container">
                <p class="format-title">{{ $prestation->format_title }}</p>
            </div>
            <div class="format-content">
                {!! nl2br(e($prestation->format_content)) !!}
            </div>
        </div>
    </div>
</div>

<div class="memory-cards-section">
    <div class="memory-cards-title">
        <h3 class="section-title">BUSINESS CASES</h3>
        <div class="title-underline"></div>
    </div>
    <div class="memory-cards-container">
        @foreach($prestation->memoryCards as $i => $memoryCard)
        <div class="memory-card" onclick="flipCard(this)">
            <div class="card-inner">
                <div class="card-front {{ !$memoryCard->image ? 'no-image' : '' }}">
                    @if($memoryCard->image)
                        <img src="{{ asset('storage/'.$memoryCard->image) }}" alt="{{ $memoryCard->continent }}">
                    @endif
                    <div class="continent-icon">
                        <img src="{{ asset('images/prestations/continent/' . strtolower($memoryCard->continent) . '.png') }}" alt="{{ $memoryCard->continent }}">
                    </div>
                    <div class="sector-label">
                        <span>SECTEUR D'ACTIVITÉ</span>
                        <h3>{{ $memoryCard->sector }}</h3>
                    </div>
                    <button class="flip-card-btn" onclick="flipCard(this.closest('.memory-card')); event.stopPropagation();">
                        Voir le cas
                    </button>
                </div>
                <div class="card-back">
                    <div class="case-description">
                        <div class="case-description-content">
                            <!-- Version desktop -->
                            <p class="desktop-only">{!! nl2br(e($memoryCard->description)) !!}</p>
                            <!-- Version mobile -->
                            <p class="mobile-only">{!! nl2br(e($memoryCard->description_mobile ?? $memoryCard->description)) !!}</p>
                        </div>
                        @if($memoryCard->content && !empty(trim($memoryCard->content)))
                        <button class="voir-plus-btn" onclick="openCasePopup('{{ addslashes($memoryCard->content) }}', event); event.stopPropagation();">
                            Voir plus
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Popup pour le cas complet -->
<div id="casePopup" class="popup">
    <div class="popup-content">
        <span class="close-popup" onclick="closeCasePopup()">&times;</span>
        <div class="popup-body">
            <p id="popupDescription"></p>
        </div>
    </div>
</div>
@endsection

<style>
@import url('https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500&display=swap');
:root {
    --primary-color: #eaf1dd;
    --secondary-color: #72717c;
    --accent-color: #eaf1dd;
    --light-gray: #f5f7f9;
    --dark-gray: #72717c;
    --accent-blue: #4c8fbb;
}
.prestation-hero {
    width: 100%;
    position: relative;
    margin-top: 65px;
}
.prestation-hero-image {
    width: 100%;
    height: 40vh;
    background-color: #f5f7f9;
    background-image: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.5)), url('{{ asset('storage/'.$prestation->hero_image) }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

    .prestation-hero-image::after {
        content: '{!! $prestation->title !!}';
        color: white;
        font-family: 'Jost', sans-serif;
        font-size: 36px;
        font-weight: 300;
        letter-spacing: 3px;
        text-transform: uppercase;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        text-align: center;
        position: relative;
        z-index: 2;
    }    .prestation-hero-image::before {
        content: '';
        position: absolute;
        bottom: 105px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background-color: white;
        border-radius: 3px;
        z-index: 10;
    }
.prestation-hero-content {
    text-align: center;
    max-width: 800px;
    padding: 40px 20px;
    margin: 0 auto;
}
.prestation-hero-title {
    font-family: 'Jost', sans-serif;
    font-size: 42px;
    color: #46454c;
    letter-spacing: 4px;
    font-weight: 300;
    text-transform: uppercase;
    margin-bottom: 15px;
    position: relative;
    display: none; /* Masqué car maintenant sur la bannière */
}
.prestation-description {
    margin-top: 40px;
    text-align: center;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
}
.prestation-description p {
    font-size: 19px;
    font-family: 'Jost', sans-serif;
    font-weight: 300;
    color: #333;
    position: relative;
    padding-left: 0;
    margin-left: 0;
    line-height: 1.8;
    margin-bottom: 10px;
    white-space: pre-line;
    text-align: center;
}

/* Nouveau conteneur pour les schémas agrandis - CADRE PLUS LARGE */
.prestation-schema-container {
    width: 135%;
    max-width: 1500px;
    margin: 100px auto;
    padding: 0 20px;
    text-align: center;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    margin-left: -21%;
}

.prestation-image {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    border-radius: 0;
    overflow: visible;
    box-shadow: none;
    background: transparent;
    display: block;
}

.prestation-image img {
    width: 100%;
    max-width: 100%;
    height: auto;
    display: block;
    margin: 0 auto;
    border-radius: 0;
    box-shadow: none;
}

/* Gestion des images desktop/mobile pour prestation 1 */
.schema-mobile {
    display: none !important;
}

.schema-desktop {
    display: block !important;
}

/* Styles spécifiques pour chaque schéma avec bordures arrondies */
.schema-1 { /* CONSEIL & DUE DILIGENCE - bordures arrondies en haut */
    border-radius: 20px 20px 0 0;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    background: white;
    padding: 0;
}

.schema-2 { /* SUIVI & COPILOTAGE - bordures arrondies en haut */
    border-radius: 20px 20px 0 0;
    overflow: hidden;
    padding: 0;
}

.schema-3 { /* FORMATION & INGENIERIE SEMINAIRE - bordures arrondies en bas */
    border-radius: 0 0 20px 20px;
    overflow: hidden;
   
    padding: 0;
}

/* Images dans les schémas avec bordures */
.schema-1 img, .schema-2 img, .schema-3 img {
    border-radius: inherit;
    width: 100%;
    height: auto;
    display: block;
}

/* Responsive pour schémas - maintenir la lisibilité */
@media (max-width: 1200px) {
    .prestation-schema-container {
        max-width: 98%;
        padding: 0 15px;
        margin: 80px auto;
    }
}

@media (max-width: 768px) {
    .prestation-schema-container {
        max-width: 100%;
        padding: 0 10px;
        margin: 60px auto;
    }
    
    .schema-1, .schema-2, .schema-3 {
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }
}
.format-box {
    background: linear-gradient(to right, #e7efd9, #dfe9cb);
    border-radius: 10px;
    padding: 20px 25px;
    margin: 40px auto;
    max-width: 800px;
    text-align: center;
    position: relative;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    color: black;
    display: block;
}
.format-title-container {
    width: 100%;
    text-align: center;
    margin-bottom: 10px;
}
.format-title {
    font-family: 'Jost', sans-serif;
    font-size: 22px;
    font-weight: 400;
    color: #72717c;
    display: inline-block;
    letter-spacing: 1px;
    margin: 0;
    line-height: 1.5;
}
.format-content {
    font-family: 'Jost', sans-serif;
    font-size: 19px;
    color: #4d4c53;
    line-height: 1.8;
    font-weight: 300;
    margin-top: 0;
}
.format-content p {
    margin-bottom: 10px;
}

/* Styles pour le texte entre accolades de la formation */
.bracketed-text-formation {
    margin: 30px 0 25px auto;
    width: 70%;
    max-width: 600px;
    position: relative;
    background-color: transparent;
    padding: 1rem;
}

.formation-text {
    position: relative;
    padding: 0 25px;
}

.formation-credentials {
    margin-bottom: 0;
    font-style: normal;
    font-size: 14px;
    line-height: 1.6;
    font-family: 'Jost', sans-serif;
    font-weight: 300;
    color: #333;
    text-align: left;
    margin: 0;
}

.bracketed-text-formation .bracket-left, .bracketed-text-formation .bracket-right {
    display: inline-block;
    font-size: 150px;
    font-weight: 100;
    color: var(--dark-gray);
    line-height: 3;
    font-family: "Times New Roman", serif;
    transform: scaleY(1.4);
}

.bracketed-text-formation .bracket-left {
    position: absolute;
    left: -45px;
    top: 43%;
    transform: translateY(-50%);
}

.bracketed-text-formation .bracket-right {
    position: absolute;
    top: 43%;
    right: -35px;
    transform: translateY(-50%);
}
.memory-cards-section {
    padding: 60px 20px;
    background: var(--lightest);
}

/* Styles pour le titre BUSINESS CASES */
.memory-cards-title {
    text-align: center;
    margin-bottom: 40px;
}

.section-title {
    font-family: 'Jost', sans-serif;
    font-size: 40px;
    font-weight: 300;
    color: #333;
    letter-spacing: 1.2px;
    margin: 0 0 25px 0;
    text-transform: uppercase;
    position: relative;
    display: inline-block;
    line-height: 1.3;
}

.title-underline {
    width: 60px;
    height: 3px;
    background: linear-gradient(to right, #333, #666);
    margin: 10px auto 0 auto;
    border-radius: 3px;
    display: block;
    margin-top: -25;
}

.memory-cards-container {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    max-width: 1400px;
    margin: 0 auto;
    justify-content: center;
}

@media (max-width: 1400px) {
    .memory-cards-container {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 1100px) {
    .memory-cards-container {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 850px) {
    .memory-cards-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 550px) {
    .memory-cards-container {
        grid-template-columns: 1fr;
    }
}

.memory-card {
    width: 100%;
    max-width: 280px;
    height: 350px;
    cursor: pointer;
    margin: 0 auto;
    position: relative;
    justify-self: center;
}

.card-inner {
    position: relative;
    width: 100%;
    height: 100%;
    border-radius: 15px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.6s ease;
    transform-style: preserve-3d;
}

.card-front, .card-back {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 15px;
    overflow: hidden;
    transition: opacity 0.3s ease;
}

.card-front {
    background-color: white;
    opacity: 1;
    z-index: 2;
    position: relative;
}

.card-front::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.3);
    z-index: 1;
    border-radius: 15px;
}

.card-front img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
    top: 0;
    left: 0;
    z-index: 0;
}

.card-front.no-image {
    background-color: white;
}

.card-front.no-image::before {
    display: none;
}

.card-back {
    background: linear-gradient(to right, #e7efd9, #dfe9cb);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 30px;
    box-sizing: border-box;
    opacity: 0;
    z-index: 1;
    transform: rotateY(180deg);
}

/* Quand la carte est retournée */
.memory-card.flipped .card-front {
    opacity: 0;
    z-index: 1;
}

.memory-card.flipped .card-back {
    opacity: 1;
    z-index: 2;
}

.memory-card.flipped .card-inner {
    transform: rotateY(180deg);
}

.continent-icon {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 40px;
    height: 40px;
    background-color: white;
    border-radius: 50%;
    padding: 5px;
    z-index: 3;
}

.continent-icon img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.sector-label {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.85);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    z-index: 2;
    border-radius: 15px;
}

.sector-label span {
    display: block;
    font-family: 'Jost', sans-serif;
    font-size: 12px;
    font-weight: 500;
    color: var(--accent-blue);
    letter-spacing: 1px;
    margin-bottom: 5px;
}

.sector-label h3 {
    font-family: 'Jost', sans-serif;
    font-size: 20px;
    font-weight: 500;
    color: #2a2a2a;
    margin: 0;
}

.flip-card-btn {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background-color: var(--accent-blue);
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 20px;
    font-family: 'Jost', sans-serif;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    z-index: 10;
}

.flip-card-btn:hover {
    background-color: #3a7a9e;
    transform: translateX(-50%) scale(1.05);
}

.case-description {
    border-radius: 15px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    height: 100%;
    position: relative;
}

.case-description-content {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding-right: 5px;
    padding-bottom: 60px;
}

.case-description-content p {
    font-family: 'Jost', sans-serif;
    font-size: 16px;
    line-height: 1.6;
    color: #333;
    text-align: left;
    margin: 0;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.voir-plus-btn {
    position: absolute;
    bottom: -11px;
    left: 50%;
    transform: translateX(-50%);
    background-color: var(--accent-blue);
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 20px;
    font-family: 'Jost', sans-serif;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    z-index: 20;
}


.voir-plus-btn:hover {
    background-color: #3a7a9e;
    transform: translateX(-50%) scale(1.05);
}

.popup {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    z-index: 1000;
    backdrop-filter: blur(5px);
    align-items: center;
    justify-content: center;
}

.popup-content {
    position: relative;
    background-color: white;
    margin: 3% auto;
    padding: 40px;
    width: 840px;
    max-width: 90%;
    height: 1050px;
    max-height: 85vh;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    animation: popupFadeIn 0.3s ease;
    overflow-y: auto;
    /* 3x plus grande que la memory card */
    aspect-ratio: 4 / 5;
}

@keyframes popupFadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.close-popup {
    position: absolute;
    right: 25px;
    top: 20px;
    font-size: 35px;
    cursor: pointer;
    color: #2a2a2a;
    transition: transform 0.3s ease;
}

.close-popup:hover {
    transform: rotate(90deg);
}

.popup-body {
    margin-top: 30px;
}

.popup-body p {
    font-family: 'Jost', sans-serif;
    font-size: 20px;
    line-height: 1.8;
    color: #4d4c53;
    text-align: justify;
    margin-bottom: 15px;
}

/* Responsive pour la popup */
@media (max-width: 1000px) {
    .popup-content {
        width: 700px;
        height: 875px;
        padding: 30px;
    }
    
    .popup-body p {
        font-size: 18px;
    }
}

@media (max-width: 768px) {
    .popup-content {
        width: 90%;
        height: 70vh;
        padding: 20px;
        margin: 10% auto;
    }
    
    .popup-body p {
        font-size: 16px;
        line-height: 1.6;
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

/* Image intro prestation 1 - cachée sur desktop */
.prestation-intro-image.mobile-only {
    display: none;
}

/* Bloc confrontation - caché sur desktop */
.confrontation-block {
    display: none;
}

/* Règles d'affichage desktop/mobile */
.mobile-only {
    display: none;
}

.desktop-only {
    display: block;
}


/* Styles pour la version mobile */
@media (max-width: 768px) {
    /* Empêcher le scroll horizontal sur toute la page */
    body {
        overflow-x: hidden;
    }
    
    .prestation-hero, .prestation-hero-content {
        overflow-x: hidden;
    }
    
    .mobile-page-header {
        display: flex !important;
    }
    
    /* Image intro prestation 1 - visible sur mobile */
    .prestation-intro-image.mobile-only {
        display: block;
        width: 100%;
        max-width: 100%;
        margin: 0 auto 12px auto;
        overflow: visible;
    }
    
    .prestation-intro-image.mobile-only img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
    }
    
    /* Presta 1 (photopresta1.png) : arrondis en haut, carré en bas */
    .prestation-intro-image.mobile-only img[alt="Conseil"] {
        border-radius: 20px 20px 0 0 !important;
    }
    
    /* Presta 2 (photopresta2.png) : arrondis en haut, carré en bas */
    .prestation-intro-image.mobile-only img[alt="Pilotage"] {
        border-radius: 20px 20px 0 0 !important;
    }
    
    /* Presta 3 (photopresta3.png) : carré en haut, arrondis en bas */
    .prestation-intro-image.mobile-only img[alt="Formation"] {
        border-radius: 0 0 20px 20px !important;
    }
    
    .prestation-hero {
        margin-top: 0;
        position: relative;
    }
    
    /* Masquer seulement l'image de hero sur mobile */
    .prestation-hero-image {
        display: none !important;
    }
    
    /* Masquer le titre hero sur mobile (on a déjà le header mobile) */
    .prestation-hero-title {
        display: none !important;
    }
    
    
    .prestation-hero-content {
        padding: 12px 12px 20px 12px;
        margin-top: -50px;
        position: static;
        z-index: auto;
    }
    
    .prestation-description {
        padding: 25px 20px;
        margin: 20px auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        max-width: 95%;
    }
    
    .prestation-description p {
        font-size: 16px;
        line-height: 1.4;
        margin-bottom: 12px;
        padding-left: 0;
        text-align: center;
    }
    
    /* Formation section simple pour mobile */
    .bracketed-text-formation {
        width: 95%;
        max-width: none;
        padding: 20px;
    }
    
    .formation-text {
        padding: 0;
        position: relative;
    }
    
    /* Cacher complètement les brackets sur mobile */
    .bracketed-text-formation .bracket-left, 
    .bracketed-text-formation .bracket-right {
        display: none !important;
    }
    
    /* Cacher version desktop sur mobile */
    .desktop-only {
        display: none !important;
    }
    
    /* Afficher version mobile sur mobile */
    .mobile-only {
        display: block !important;
    }
    
    /* Accolades bleues dans le texte mobile */
    .blue-bracket {
        color: var(--accent-blue);
        font-weight: 400;
        font-size: 14px;
    }
    
    /* Aligner le texte de formation à droite sur mobile - style page d'accueil */
    .formation-credentials.mobile-only {
        text-align: right;
        font-size: 12px;
        line-height: 1.5;
        padding: 0 8px;
        display: block !important;
        visibility: visible !important;
        color: #444;
        font-weight: 300;
        font-style: italic;
    }
    
    .formation-credentials {
        font-size: 12px;
        line-height: 1.7;
        padding: 0;
        text-align: left;
        color: #444;
        font-weight: 300;
        font-style: italic;
    }
    
    /* Schémas - version mobile SANS cadre gris */
    .prestation-schema-container {
        width: 100%;
        max-width: 100%;
        margin: 25px 0;
        padding: 0;
        display: block;
        margin-left: 0;
        overflow-x: hidden;
    }
    
    .prestation-image {
        margin: 25px auto;
        max-width: 100%;
        width: 100%;
        border-radius: 0 !important;
        overflow: visible;
        box-shadow: none;
        background: transparent;
    }
    
    .prestation-image img {
        max-width: 100%;
        width: 100%;
        height: auto;
        display: block;
        object-fit: contain;
        margin-left: 0;
    }
    
    /* Afficher image mobile pour prestation 1 et 2 sur mobile */
    .schema-mobile {
        display: block !important;
        margin-bottom: 40px;
    }
    
    .schema-mobile:last-of-type {
        margin-bottom: 0;
    }
    
    .schema-desktop {
        display: none !important;
    }
    
    /* Presta 1 - schema mobile (prestation1.png) : arrondis en haut, carré en bas */
    .schema-1 .schema-mobile {
        border-radius: 20px 20px 0 0 !important;
        overflow: hidden;
    }
    
    /* Presta 2 - schemas mobiles (prestation2-1.png et prestation2-2.png) */
    .schema-2 .schema-mobile[alt*="Part 1"] {
        border-radius: 20px 20px 0 0 !important; /* Premier : arrondis en haut, carré en bas */
        overflow: hidden;
    }
    
    .schema-2 .schema-mobile[alt*="Part 2"] {
        border-radius: 20px 20px 0 0 !important; /* Deuxième : arrondis en haut, carré en bas */
        overflow: hidden;
    }
    
    /* Presta 3 - schemas mobiles (prestation3-1.png, prestation3-2.png, prestation3-3.png) */
    .schema-3 .schema-mobile[alt*="Part 1"] {
        border-radius: 0 0 20px 20px !important; /* Premier : carré en haut, arrondis en bas */
        overflow: hidden;
    }
    
    .schema-3 .schema-mobile[alt*="Part 2"] {
        border-radius: 0 0 20px 20px !important; /* Deuxième : carré en haut, arrondis en bas */
        overflow: hidden;
    }
    
    .schema-3 .schema-mobile[alt*="Part 3"] {
        border-radius: 0 0 20px 20px !important; /* Troisième : carré en haut, arrondis en bas */
        overflow: hidden;
    }
    
    /* Schémas empilés verticalement */
    .schema-1, .schema-2, .schema-3 {
        border-radius: 0;
        margin-bottom: 15px;
        width: 100%;
        overflow: visible;
    }
    
    /* Bloc confrontation prestation 1 - visible sur mobile */
    .confrontation-block {
        display: block;
        background-color: white;
        padding: 1rem 1rem;
        border-radius: 12px;
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.05);
        margin: 25px auto;
        max-width: 95%;
        position: relative;
        border: 1px solid rgba(0, 0, 0, 0.03);
    }
    
    .confrontation-block::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background-color: var(--primary-color);
    }
    
    .confrontation-text {
        font-size: 16px;
        line-height: 1.4;
        font-family: 'Jost', sans-serif;
        font-weight: 300;
        color: #333;
        margin: 0;
        padding-left: 1rem;
    }
    
    /* Format box */
    .format-box {
        margin: 25px auto;
        padding: 15px 20px;
        max-width: 95%;
        border-radius: 15px;
    }
    
    .format-title-container {
        margin-bottom: 5px;
    }
    
    .format-title {
        font-size: 19px;
        margin-bottom: 5px;
        letter-spacing: 1px;
        font-weight: 300;
        line-height: 1.3;
    }
    
    .format-content {
        font-size: 16px;
        line-height: 1.4;
        margin-top: 5px;
    }
    
    /* Memory cards section */
    .memory-cards-section {
        padding: 30px 15px;
        margin-top: 20px;
    }
    
    /* Titre BUSINESS CASES mobile */
    .memory-cards-title {
        margin-bottom: 30px;
    }
    
    .section-title {
        font-size: 28px;
        margin-bottom: 15px;
    }
    
    .title-underline {
        width: 60px;
        height: 3px;
        margin-top: 10px;
    }
    
    .memory-cards-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        max-width: 100%;
    }
    
    .memory-card {
        width: 100%;
        max-width: none;
        height: 280px;
        margin: 0 auto;
    }
    
    .card-front, .card-back {
        width: 100%;
        height: 280px;
        border-radius: 12px;
    }
    
    .card-back {
        padding: 15px;
    }
    
    .case-description-content {
        padding-right: 5px;
        padding-bottom: 45px;
    }
    
    .sector-label h3 {
        font-size: 13px;
    }
    
    .sector-label span {
        font-size: 9px;
    }
    
    .case-description p {
        font-size: 14px;
        line-height: 1.5;
    }
    
    /* Texte du verso des memory cards - adapté à la taille réduite */
    .case-description-content p {
        font-size: 14px;
        line-height: 1.5;
    }
    
    .flip-card-btn {
        padding: 6px 14px;
        font-size: 12px;
        bottom: 12px;
    }
    
    .voir-plus-btn {
        padding: 6px 14px;
        font-size: 12px;
        bottom: 12px;
    }
    
    /* Popup mobile */
    .popup-content {
        padding: 20px 15px;
        margin: 5% auto;
        width: 300px;
        max-width: 90%;
        height: 75vh;
        max-height: 75vh;
        border-radius: 15px;
    }
    
    .popup-body {
        margin-top: 15px;
    }
    
    .popup-body p {
        font-size: 14px;
        line-height: 1.6;
        text-align: left;
    }
    
    .close-popup {
        right: 12px;
        top: 12px;
        font-size: 28px;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 50%;
    }
}

/* Styles pour très petits écrans mobiles - 576px */
@media (max-width: 576px) {
    /* Textes introductifs - même taille que page d'accueil mobile */
    .prestation-description p {
        font-size: 15px;
        line-height: 1.4;
    }
    
    /* Bloc confrontation - petits écrans */
    .confrontation-text {
        font-size: 15px;
        line-height: 1.4;
        padding-left: 0.8rem;
    }
    
    /* Format box - petits écrans */
    .format-box {
        padding: 12px 15px;
    }
    
    .format-title {
        font-size: 19px;
        line-height: 1.3;
    }
    
    .format-content {
        font-size: 15px;
        line-height: 1.4;
    }
    
    /* Titre BUSINESS CASES - petits écrans */
    .section-title {
        font-size: 24px;
    }
}
</style>

<script>
function flipCard(card) {
    card.classList.toggle('flipped');
}

function openCasePopup(content, event) {
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
    const popup = document.getElementById('casePopup');
    const description = document.getElementById('popupDescription');
    
    // Affiche le contenu complet de la memory card
    description.innerHTML = content ? content.replace(/\n/g, '<br>') : '';
    popup.style.display = "block";
    
    // Empêcher la propagation du scroll
    document.body.style.overflow = 'hidden';
}

function closeCasePopup() {
    document.getElementById('casePopup').style.display = "none";
    // Réactiver le scroll
    document.body.style.overflow = 'auto';
}

// Fermer le popup en cliquant à l'extérieur
window.onclick = function(event) {
    const popup = document.getElementById('casePopup');
    if (event.target == popup) {
        closeCasePopup();
    }
}

// Les boutons "Voir plus" sont gérés directement via onclick dans le HTML
</script> 