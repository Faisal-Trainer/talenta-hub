<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'no-referrer-when-downgrade');
        
        // Content Security Policy
        // Note: For local development with Vite/Hot Reload, we might need to adjust this.
        // We'll use a policy that allows local assets and common CDNs.
        $csp = "default-src 'self'; ";

        // For local development with Vite
        $isLocal = app()->isLocal();
        $viteUrl = "http://localhost:5173";
        $viteWs = "ws://localhost:5173";

        $csp .= "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com " . ($isLocal ? $viteUrl : "") . "; ";
        $csp .= "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net " . ($isLocal ? $viteUrl : "") . "; ";
        $csp .= "img-src 'self' data: https: " . ($isLocal ? $viteUrl : "") . "; ";
        $csp .= "font-src 'self' https://fonts.gstatic.com; ";
        $csp .= "connect-src 'self' ws: wss: " . ($isLocal ? $viteUrl . " " . $viteWs : "") . "; "; 
        $csp .= "object-src 'none'; ";
        $csp .= "base-uri 'self'; ";
        $csp .= "form-action 'self'; ";
        $csp .= "frame-ancestors 'none'; ";
        
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
