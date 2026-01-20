@extends('layouts.app')

@section('title', 'Session expirée - AMARINTE')
@section('description', 'Votre session a expiré.')

@section('content')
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
        border: 10px solid #ffc107;
        border-radius: 50%;
        padding: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100px;
        height: 100px;
        box-shadow: 0 10px 30px rgba(255, 193, 7, 0.3);
        margin-bottom: 2rem;
        animation: clockTick 1s ease-in-out infinite;
    }
    
    @keyframes clockTick {
        0%, 100% {
            transform: rotate(-5deg);
        }
        50% {
            transform: rotate(5deg);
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
        color: #ffc107;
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
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(92, 155, 214, 0.1));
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
            border: 8px solid #ffc107;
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
    
    <div class="error-medallion">
        <img src="{{ asset('images/logoarbre.webp') }}" alt="AMARINTE Logo">
    </div>
    
    <h1 class="error-code">419</h1>
    <h2 class="error-title">Session expirée</h2>
    <p class="error-message">
        Votre session a expiré pour des raisons de sécurité.<br>
        Veuillez actualiser la page et réessayer.
    </p>
    
    <div class="error-actions">
        <a href="javascript:location.reload()" class="error-btn">
            Actualiser la page
        </a>
        <a href="{{ url('/') }}" class="error-btn secondary">
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection
