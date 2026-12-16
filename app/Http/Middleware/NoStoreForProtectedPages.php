<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoStoreForProtectedPages
{
    /**
     * Cegah browser menyimpan halaman yang membutuhkan login.
     *
     * Header no-store juga dikirim untuk request tanpa sesi ke route
     * ber-middleware auth, sehingga redirect ke login tidak di-cache.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $route = $request->route();
        $middleware = $route ? $route->gatherMiddleware() : [];

        $protected = $request->user() !== null
            || $request->is('admin/*', 'guru/*')
            || in_array('auth', $middleware, true)
            || in_array(Authenticate::class, $middleware, true);

        if ($protected) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        return $response;
    }
}
