<?php

namespace App\Http\Middleware;

use App\Support\HtmlToMarkdown;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * For public pages only:
 *  - answers "Accept: text/markdown" with a Markdown rendering of the page
 *  - advertises llms.txt, the sitemap and the Markdown alternate in Link headers
 */
class AgentFriendlyResponses
{
    private const PUBLIC = ['/', 'services', 'services/*', 'about', 'service-area', 'contact', 'gallery',
        'areas/*', 'booking', 'terms', 'privacy'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || ! $request->is(...self::PUBLIC) || $response->getStatusCode() !== 200) {
            return $response;
        }

        $response->headers->set('Vary', trim($response->headers->get('Vary') . ', Accept', ', '));
        $response->headers->set('Link', implode(', ', [
            '<' . url('/llms.txt') . '>; rel="describedby"; type="text/plain"',
            '<' . url('/sitemap.xml') . '>; rel="sitemap"; type="application/xml"',
            '<' . $request->url() . '>; rel="alternate"; type="text/markdown"',
        ]), false);

        $type = (string) $response->headers->get('Content-Type');
        if ($this->wantsMarkdown($request) && str_starts_with($type, 'text/html')) {
            $md = HtmlToMarkdown::convert((string) $response->getContent());
            if ($md !== '') {
                $response->setContent($md);
                $response->headers->set('Content-Type', 'text/markdown; charset=UTF-8');
                $response->headers->set('X-Markdown-Tokens', (string) (int) ceil(strlen($md) / 4));
            }
        }

        return $response;
    }

    /** True only when text/markdown is listed with a higher q than text/html. */
    private function wantsMarkdown(Request $request): bool
    {
        $q = ['text/markdown' => null, 'text/html' => null];
        foreach (explode(',', (string) $request->header('Accept')) as $part) {
            $bits = array_map('trim', explode(';', $part));
            if (array_key_exists($bits[0], $q)) {
                $w = 1.0;
                foreach (array_slice($bits, 1) as $b) {
                    if (str_starts_with($b, 'q=')) {
                        $w = (float) substr($b, 2);
                    }
                }
                $q[$bits[0]] = $w;
            }
        }

        return $q['text/markdown'] !== null && $q['text/markdown'] > 0 && $q['text/markdown'] >= ($q['text/html'] ?? 0);
    }
}
