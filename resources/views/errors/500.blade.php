<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur serveur - AMARINTE</title>
    <meta name="description" content="Une erreur est survenue sur le serveur.">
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
        animation: errorMedallionShake 2s ease-in-out infinite;
    }
    
    @keyframes errorMedallionShake {
        0%, 100% {
            transform: rotate(0deg);
        }
        10%, 30%, 50%, 70%, 90% {
            transform: rotate(-3deg);
        }
        20%, 40%, 60%, 80% {
            transform: rotate(3deg);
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
        color: #dc3545;
        font-weight: 300;
        margin: 0;
        line-height: 1;
        animation: errorGlow 2s ease-in-out infinite;
    }
    
    @keyframes errorGlow {
        0%, 100% {
            text-shadow: 0 0 10px rgba(220, 53, 69, 0.3);
        }
        50% {
            text-shadow: 0 0 20px rgba(220, 53, 69, 0.6);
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
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(92, 155, 214, 0.1));
        z-index: -1;
        animation: decorationFloat 6s ease-in-out infinite;
    }
    
    @keyframes decorationFloat {
        0%, 100% {
            transform: translate(0, 0) scale(1);
        }
        50% {
            transform: translate(20px, -20px) scale(1.1);
        }
    }
    
    .error-decoration:nth-child(1) {
        top: -150px;
        left: -150px;
    }
    
    .error-decoration:nth-child(2) {
        bottom: -150px;
        right: -150px;
        animation-delay: 3s;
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
    
    <h1 class="error-code">500</h1>
    <h2 class="error-title">Erreur serveur</h2>
    <p class="error-message">
        Une erreur inattendue s'est produite sur nos serveurs.<br>
        Nos équipes techniques ont été informées et travaillent à résoudre le problème.
    </p>
    
    <div class="error-actions">
        <a href="{{ url('/') }}" class="error-btn">
            Retour à l'accueil
        </a>
        <a href="javascript:history.back()" class="error-btn secondary">
            Page précédente
        </a>
    </div>
</div>

</body>
</html>
