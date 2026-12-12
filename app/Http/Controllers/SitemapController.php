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
        $views = resource_path('views');
        $catalog = config_path('services_catalog.php');
        $seo = config_path('seo.php');

        // url => file whose last change means the page changed
        $urls = [
            url('/') => $views . '/new.blade.php',
            route('all-services') => $views . '/services/show.blade.php',
            route('all-about') => $views . '/all-about.blade.php',
            route('service-area') => $views . '/service.blade.php',
            route('contact') => $views . '/facility.blade.php',
            route('gallery') => $views . '/gallery.blade.php',
            route('booking.index') => $views . '/booking.blade.php',
            route('legal.terms') => $views . '/seo/terms.blade.php',
            route('legal.privacy') => $views . '/seo/privacy.blade.php',
        ];

        foreach (array_keys(config('services_catalog', [])) as $slug) {
            $urls[route('seo.service', $slug)] = $catalog;
        }
        foreach (config('seo.cities', []) as $slug => $city) {
            if (self::cityIsIndexable($city)) {
                $urls[route('seo.city', $slug)] = $seo;
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u => $file) {
            $mtime = is_file($file) ? filemtime($file) : null;
            $xml .= '  <url><loc>' . htmlspecialchars($u, ENT_XML1) . '</loc>'
                . ($mtime ? '<lastmod>' . gmdate('Y-m-d', $mtime) . '</lastmod>' : '')
                . "</url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $signal = collect(config('seo.content_signals', []))
            ->map(fn ($v, $k) => $k . '=' . ($v ? 'yes' : 'no'))->implode(', ');

        $private = [
            'Disallow: /admin/', 'Disallow: /Admin/', 'Disallow: /analysis', 'Disallow: /dashboard',
            'Disallow: /profile', 'Disallow: /login', 'Disallow: /register', 'Disallow: /forgot-password',
            'Disallow: /reset-password', 'Disallow: /verify-email', 'Disallow: /booking/confirm/', 'Disallow: /qr',
        ];

        $lines = ['User-agent: *', 'Content-Signal: ' . $signal, 'Allow: /', ...$private, ''];

        // AI crawlers. Bots that fetch pages to answer a user (search / assistants)
        // follow the ai-input signal; bots that collect training data follow ai-train.
        $answer = ['OAI-SearchBot', 'ChatGPT-User', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User'];
        $train = ['GPTBot', 'ClaudeBot', 'Google-Extended', 'Applebot-Extended', 'CCBot'];
        $allowAi = (bool) config('seo.allow_ai_crawlers', true);
        $groups = [
            [$answer, $allowAi && config('seo.content_signals.ai-input')],
            [$train, $allowAi && config('seo.content_signals.ai-train')],
        ];
        foreach ($groups as [$bots, $allowed]) {
            foreach ($bots as $bot) {
                $lines[] = 'User-agent: ' . $bot;
                $lines[] = 'Content-Signal: ' . $signal;
                if ($allowed) {
                    $lines[] = 'Allow: /';
                    array_push($lines, ...$private);
                } else {
                    $lines[] = 'Disallow: /';
                }
                $lines[] = '';
            }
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
        $out[] = '- [Terms of service](' . route('legal.terms') . ')';
        $out[] = '- [Privacy policy](' . route('legal.privacy') . ')';
        $out[] = '';
        $out[] = '## Areas served';
        $out[] = implode(', ', array_map(fn ($c) => $c['name'], config('seo.cities', []))) . ' (Western Washington).';

        return response(implode("\n", $out) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
