<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service indisponible - AMARINTE</title>
    <meta name="description" content="Le site est temporairement en maintenance.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Jost', sans-serif;
            background: white;
        }
    </style>
</head>
<body>

<style>
    .error-container {
        min-height: 80vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2rem;
        background: white;
        position: relative;
        overflow: hidden;
    }
    
    .error-medallion {
        background-color: white;
        border: 10px solid #44aa00;
        border-radius: 50%;
        padding: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100px;
        height: 100px;
        box-shadow: 0 10px 30px rgba(68, 170, 0, 0.3);
        margin-bottom: 2rem;
        position: relative;
        animation: maintenancePulse 2s ease-in-out infinite;
    }
    
    @keyframes maintenancePulse {
        0%, 100% {
            transform: scale(1);
            box-shadow: 0 10px 30px rgba(68, 170, 0, 0.3);
        }
        50% {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(68, 170, 0, 0.5);
        }
    }
    
    /* Cercle animé autour du médaillon */
    .error-medallion::after {
        content: '';
        position: absolute;
        top: -15px;
        left: -15px;
        right: -15px;
        bottom: -15px;
        border: 3px solid #44aa00;
        border-radius: 50%;
        opacity: 0;
        animation: ripple 2s ease-out infinite;
    }
    
    @keyframes ripple {
        0% {
            transform: scale(1);
            opacity: 0.6;
        }
        100% {
            transform: scale(1.3);
            opacity: 0;
        }
    }
    
    .error-medallion img {
        width: 90px;
        height: 125px;
        object-fit: contain;
        opacity: 0.9;
    }
    
    .error-code {
        font-family: 'AUDREY', 'Jost', sans-serif;
        font-size: 120px;
        color: #44aa00;
        font-weight: 300;
        margin: 0;
        line-height: 1;
    }
    
    .error-title {
        font-family: 'Jost', sans-serif;
        font-size: 32px;
        color: #2a2a2a;
        font-weight: 400;
        margin: 1rem 0;
        text-align: center;
    }
    
    .error-message {
        font-family: 'Jost', sans-serif;
        font-size: 18px;
        color: #666;
        font-weight: 300;
        margin: 1rem 0 2rem 0;
        text-align: center;
        max-width: 600px;
        line-height: 1.6;
    }
    
    .error-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .error-btn {
        display: inline-block;
        padding: 12px 30px;
        background-color: #44aa00;
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-family: 'Jost', sans-serif;
        font-size: 16px;
        font-weight: 400;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(68, 170, 0, 0.3);
    }
    
    .error-btn:hover {
        background-color: #389200;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(68, 170, 0, 0.4);
    }
    
    /* Loading animation */
    .loading-dots {
        display: flex;
        gap: 8px;
        margin-top: 1rem;
    }
    
    .loading-dot {
        width: 12px;
        height: 12px;
        background-color: #44aa00;
        border-radius: 50%;
        animation: loadingBounce 1.4s ease-in-out infinite;
    }
    
    .loading-dot:nth-child(2) {
        animation-delay: 0.2s;
    }
    
    .loading-dot:nth-child(3) {
        animation-delay: 0.4s;
    }
    
    @keyframes loadingBounce {
        0%, 80%, 100% {
            transform: scale(0.8);
            opacity: 0.5;
        }
        40% {
            transform: scale(1.2);
            opacity: 1;
        }
    }
    
    /* Décoration d'arrière-plan */
    .error-decoration {
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(68, 170, 0, 0.1), rgba(92, 155, 214, 0.1));
        z-index: -1;
        animation: decorationRotate 20s linear infinite;
    }
    
    @keyframes decorationRotate {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }
    
    .error-decoration:nth-child(1) {
        top: -150px;
        left: -150px;
    }
    
    .error-decoration:nth-child(2) {
        bottom: -150px;
        right: -150px;
        animation-direction: reverse;
    }
    
    /* Responsive mobile */
    @media (max-width: 768px) {
        .error-code {
            font-size: 80px;
        }
        
        .error-title {
            font-size: 24px;
        }
        
        .error-message {
            font-size: 16px;
            padding: 0 1rem;
        }
        
        .error-medallion {
            width: 70px;
            height: 70px;
            padding: 20px;
            border: 8px solid #44aa00;
        }
        
        .error-medallion img {
            width: 60px;
            height: 85px;
        }
        
        .error-actions {
            width: 100%;
            max-width: 300px;
        }
        
        .error-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="error-container">
    <div class="error-decoration"></div>
    <div class="error-decoration"></div>
    
    <h1 class="error-code">503</h1>
    <h2 class="error-title">Service temporairement indisponible</h2>
    <p class="error-message">
        Nous effectuons actuellement une maintenance pour améliorer votre expérience.<br>
        Le site sera de retour très prochainement.
    </p>
    
    <div class="loading-dots">
        <div class="loading-dot"></div>
        <div class="loading-dot"></div>
        <div class="loading-dot"></div>
    </div>
    
    <div class="error-actions" style="margin-top: 2rem;">
        <a href="{{ url('/') }}" class="error-btn">
            Réessayer
        </a>
    </div>
</div>

</body>
</html>
