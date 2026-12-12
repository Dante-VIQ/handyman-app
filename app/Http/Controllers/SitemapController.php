<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * Generates sitemap.xml, robots.txt and llms.txt from routes and config so
 * they can never drift from the real site (or point at the wrong domain).
 */
class SitemapController extends Controller
{
    /** City pages are only indexable once they carry real local content. */
    public static function cityIsIndexable(array $city): bool
    {
        return count($city['notes'] ?? []) >= (int) config('seo.min_local_notes', 2);
    }

    public function index(): Response
    {
        $urls = [
            url('/'),
            route('all-services'),
            route('all-about'),
            route('service-area'),
            route('contact'),
            route('gallery'),
            route('booking.index'),
        ];

        foreach (array_keys(config('services_catalog', [])) as $slug) {
            $urls[] = route('seo.service', $slug);
        }
        foreach (config('seo.cities', []) as $slug => $city) {
            if (self::cityIsIndexable($city)) {
                $urls[] = route('seo.city', $slug);
            }
        }

        // lastmod is omitted on purpose: a fake "today" on every URL teaches
        // search engines to ignore the field.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (array_unique($urls) as $u) {
            $xml .= '  <url><loc>' . htmlspecialchars($u, ENT_XML1) . "</loc></url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin/',
            'Disallow: /Admin/',
            'Disallow: /analysis',
            'Disallow: /dashboard',
            'Disallow: /profile',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /verify-email',
            'Disallow: /booking/confirm/',
            'Disallow: /qr',
            '',
        ];

        // Explicit rules for AI assistants / AI search crawlers.
        $ai = ['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User',
            'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended', 'CCBot'];
        $allow = (bool) config('seo.allow_ai_crawlers', true);
        foreach ($ai as $bot) {
            $lines[] = 'User-agent: ' . $bot;
            $lines[] = $allow ? 'Allow: /' : 'Disallow: /';
            $lines[] = '';
        }

        $lines[] = 'Sitemap: ' . url('/sitemap.xml');

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llms(): Response
    {
        $b = config('business');
        $out = ['# ' . $b['name'], '', '> ' . $b['description'], ''];
        $out[] = '- Based in: ' . $b['city'] . ', ' . $b['region'];
        $out[] = '- Phone: ' . $b['phone'];
        if (! empty($b['email'])) {
            $out[] = '- Email: ' . $b['email'];
        }
        $out[] = '- Book online: ' . route('booking.index');
        $out[] = '';
        $out[] = '## Services';
        foreach (config('services_catalog', []) as $slug => $s) {
            $out[] = '- [' . $s['name'] . '](' . route('seo.service', $slug) . '): ' . $s['description'];
        }
        $out[] = '';
        $out[] = '## Pages';
        $out[] = '- [Service area](' . route('service-area') . ')';
        $out[] = '- [About](' . route('all-about') . ')';
        $out[] = '- [Gallery](' . route('gallery') . ')';
        $out[] = '- [Contact](' . route('contact') . ')';
        $out[] = '';
        $out[] = '## Areas served';
        $out[] = implode(', ', array_map(fn ($c) => $c['name'], config('seo.cities', []))) . ' (Western Washington).';

        return response(implode("\n", $out) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
