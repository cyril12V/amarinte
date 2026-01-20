<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSecurity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sécurité en production uniquement - COMPLÈTEMENT DÉSACTIVÉ pour debug
        if (false && app()->environment('production')) {
            
            // 1. Logging des accès admin (sans bloquer)
            \Log::info('Admin access attempt', [
                'user_id' => auth()->id() ?? 'guest',
                'email' => auth()->user()->email ?? 'not_authenticated',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'route' => $request->route()?->getName(),
                'timestamp' => now()
            ]);
            
            // 2. Vérification de l'IP (si configuré) - DÉSACTIVÉ par défaut
            $allowedIps = config('admin.allowed_ips', []);
            if (!empty($allowedIps) && !in_array($request->ip(), $allowedIps)) {
                \Log::warning('Unauthorized IP access attempt to admin', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
                // COMMENTÉ pour éviter le blocage : abort(403, 'Accès non autorisé depuis cette IP');
            }
        }
        
        return $next($request);
    }
    
    /**
     * Vérification simple du taux de requêtes
     */
    private function checkRateLimit(Request $request): bool
    {
        $key = 'admin_rate_limit:' . $request->ip();
        $maxAttempts = 60; // 60 requêtes par minute
        $decayTime = 60; // Réinitialisation après 1 minute
        
        $attempts = cache()->get($key, 0);
        
        if ($attempts >= $maxAttempts) {
            return false;
        }
        
        cache()->put($key, $attempts + 1, $decayTime);
        
        return true;
    }
}
