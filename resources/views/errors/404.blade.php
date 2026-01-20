<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable - AMARINTE</title>
    <meta name="description" content="La page que vous recherchez n'existe pas ou a été déplacée.">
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
        border: 10px solid #5c9bd6;
        border-radius: 50%;
        padding: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100px;
        height: 100px;
        box-shadow: 0 10px 30px rgba(92, 155, 214, 0.3);
        margin-bottom: 2rem;
        animation: errorMedallionFloat 3s ease-in-out infinite;
    }
    
    @keyframes errorMedallionFloat {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-20px) rotate(5deg);
        }
    }
    
    .error-medallion img {
        width: 90px;
        height: 125px;
        object-fit: contain;
        opacity: 0.8;
    }
    
    .error-code {
        font-family: 'AUDREY', 'Jost', sans-serif;
        font-size: 120px;
        color: #5c9bd6;
        font-weight: 300;
        margin: 0;
        line-height: 1;
        animation: errorPulse 2s ease-in-out infinite;
    }
    
    @keyframes errorPulse {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: 0.7;
            transform: scale(1.05);
        }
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
        background-color: #5c9bd6;
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-family: 'Jost', sans-serif;
        font-size: 16px;
        font-weight: 400;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(92, 155, 214, 0.3);
    }
    
    .error-btn:hover {
        background-color: #4a89c4;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(92, 155, 214, 0.4);
    }
    
    .error-btn.secondary {
        background-color: #44aa00;
    }
    
    .error-btn.secondary:hover {
        background-color: #389200;
    }
    
    /* Décoration d'arrière-plan */
    .error-decoration {
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(92, 155, 214, 0.1), rgba(68, 170, 0, 0.1));
        z-index: -1;
    }
    
    .error-decoration:nth-child(1) {
        top: -150px;
        left: -150px;
    }
    
    .error-decoration:nth-child(2) {
        bottom: -150px;
        right: -150px;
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
            border: 8px solid #5c9bd6;
        }
        
        .error-medallion img {
            width: 60px;
            height: 85px;
        }
        
        .error-actions {
            flex-direction: column;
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
    
    <h1 class="error-code">404</h1>
    <h2 class="error-title">Page introuvable</h2>
    <p class="error-message">
        Désolé, la page que vous recherchez n'existe pas ou a été déplacée.<br>
        Peut-être avez-vous mal saisi l'adresse ou la page a-t-elle été supprimée.
    </p>
    
    <div class="error-actions">
        <a href="{{ url('/') }}" class="error-btn">
            Retour à l'accueil
        </a>
        <a href="{{ url('/contact') }}" class="error-btn secondary">
            Nous contacter
        </a>
    </div>
</div>

</body>
</html>
