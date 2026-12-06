<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsPrivateNetworkMiddleware
{
    /**
     * Menambahkan header Access-Control-Allow-Private-Network untuk mendukung
     * permintaan lintas jaringan (CORS + Private Network Access di Chrome).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->headers->has('Access-Control-Request-Private-Network') || $request->isMethod('OPTIONS')) {
            $response->headers->set('Access-Control-Allow-Private-Network', 'true');
        }

        return $response;
    }
}
