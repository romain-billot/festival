<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();
        $requestedUrl = $request->fullUrl();
        $routeName = $request->route()?->getName();

        // Vérifier si l'utilisateur est authentifié
        if (!$user) {
            $this->logSecurityEvent('unauthenticated_admin_access', [
                'ip' => $ipAddress,
                'user_agent' => $userAgent,
                'requested_url' => $requestedUrl,
                'route' => $routeName,
            ]);

            return redirect()->route('login')->withErrors([
                'message' => 'Veuillez vous connecter pour accéder à cette page.',
            ]);
        }

        // Vérifier si l'utilisateur est admin
        if (!$user->isAdmin()) {
            $this->logSecurityEvent('unauthorized_admin_access', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role,
                'ip' => $ipAddress,
                'user_agent' => $userAgent,
                'requested_url' => $requestedUrl,
                'route' => $routeName,
            ]);

            // Rate limiting pour les tentatives d'accès non autorisé
            $rateLimitKey = "failed_admin_access:{$ipAddress}";
            $lockoutDuration = config('security.admin.lockout_duration', 300);
            $maxAttempts = config('security.admin.max_failed_attempts', 3);

            RateLimiter::hit($rateLimitKey, $lockoutDuration);

            if (RateLimiter::tooManyAttempts($rateLimitKey, $maxAttempts)) {
                $this->logSecurityEvent('admin_access_rate_limited', [
                    'user_id' => $user->id,
                    'ip' => $ipAddress,
                    'attempts' => RateLimiter::attempts($rateLimitKey),
                ]);

                abort(429, 'Trop de tentatives d\'accès. Réessayez plus tard.');
            }

            return redirect()->route('home')->withErrors([
                'access' => 'Accès non autorisé. Cette tentative a été enregistrée.',
            ]);
        }

        // Effacer le rate limiting en cas d'accès légitime
        RateLimiter::clear("failed_admin_access:{$ipAddress}");

        // Logger l'accès admin légitime
        $this->logAdminAccess($user, $request);

        return $next($request);
    }

    /**
     * Log des événements de sécurité
     */
    private function logSecurityEvent(string $event, array $context): void
    {
        Log::warning("Security Event: {$event}", array_merge($context, [
            'timestamp' => now()->toISOString(),
            'event_type' => 'security',
        ]));
    }

    /**
     * Log des accès admin légitimes
     */
    private function logAdminAccess($user, Request $request): void
    {
        // Logger seulement les actions importantes (pas les GET simples)
        if (!$request->isMethod('GET')) {
            Log::info('Admin Access', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'action' => $request->route()?->getName(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'timestamp' => now()->toISOString(),
                'event_type' => 'admin_activity',
            ]);
        }
    }
}
