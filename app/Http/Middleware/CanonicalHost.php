<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permanently redirect any other hostname (www vs apex, old domains) to the
 * host in APP_URL so search engines see one site, not several duplicates.
 * Only GET/HEAD in production; health checks and non-production are skipped.
 */
class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->environment('production') || ! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        if ($request->is('up')) {
            return $next($request);
        }

        $canonical = parse_url((string) config('app.url'));
        $host = $canonical['host'] ?? null;

        if ($host && strcasecmp($request->getHost(), $host) !== 0) {
            return redirect()->to('https://' . $host . $request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
