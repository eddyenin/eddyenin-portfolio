<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CachePages
{
    /**
     * Let the CDN keep successful pages for a day. Each deployment starts with
     * an empty cache, so a new release is visible straight away.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (app()->isProduction() && $request->isMethodCacheable() && $response->isSuccessful()) {
            $response->headers->set('Cache-Control', 'public, max-age=0, s-maxage=86400, stale-while-revalidate=604800');
        }

        return $response;
    }
}
