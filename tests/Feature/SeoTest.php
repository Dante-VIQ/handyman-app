<?php

use function Pest\Laravel\get;

it('serves a generated sitemap with service pages and no confirmation links', function () {
    $body = get('/sitemap.xml')->assertOk()->getContent();

    expect($body)->toContain(route('seo.service', 'bathroom'))
        ->and($body)->toContain(route('booking.index'))
        ->and($body)->not->toContain('/booking/confirm')
        ->and($body)->not->toContain('/admin');
});

it('keeps thin city pages out of the index and sitemap', function () {
    config(['seo.min_local_notes' => 2, 'seo.cities.auburn.notes' => []]);

    get(route('seo.city', 'auburn'))->assertOk()->assertSee('noindex', false);
    expect(get('/sitemap.xml')->getContent())->not->toContain(route('seo.city', 'auburn'));
});

it('indexes a city page once it has enough local notes', function () {
    config(['seo.cities.auburn.notes' => ['One real detail.', 'Another real detail.']]);

    get(route('seo.city', 'auburn'))->assertOk()->assertDontSee('noindex', false);
    expect(get('/sitemap.xml')->getContent())->toContain(route('seo.city', 'auburn'));
});

it('serves robots.txt that blocks private areas and lists the sitemap', function () {
    get('/robots.txt')->assertOk()
        ->assertSee('Disallow: /admin/', false)
        ->assertSee('Disallow: /booking/confirm/', false)
        ->assertSee('Sitemap: ' . url('/sitemap.xml'), false);
});

it('serves llms.txt', function () {
    get('/llms.txt')->assertOk()->assertSee(config('business.name'), false);
});

it('returns 404 for unknown service and city slugs', function () {
    get('/services/nope')->assertNotFound();
    get('/areas/nope')->assertNotFound();
});

it('renders one business schema on the home page without invented ratings', function () {
    $html = get('/')->assertOk()->getContent();

    expect(substr_count($html, 'HomeAndConstructionBusiness'))->toBe(1)
        ->and($html)->not->toContain('aggregateRating')
        ->and($html)->not->toContain('YOUR_VERIFICATION_CODE');
});

it('marks private pages noindex', function () {
    get('/login')->assertOk()->assertSee('noindex', false);
});

it('declares content signals in robots.txt', function () {
    get('/robots.txt')->assertOk()->assertSee('Content-Signal: search=yes, ai-input=yes, ai-train=no', false);
});

it('puts lastmod dates on sitemap entries', function () {
    expect(get('/sitemap.xml')->getContent())->toMatch('/<lastmod>\d{4}-\d{2}-\d{2}<\/lastmod>/');
});

it('serves markdown to agents that ask for it', function () {
    $r = get('/', ['Accept' => 'text/markdown'])->assertOk();

    expect($r->headers->get('Content-Type'))->toStartWith('text/markdown')
        ->and($r->getContent())->not->toContain('<div');
});

it('serves html by default and sends Link headers', function () {
    $r = get('/')->assertOk();

    expect($r->headers->get('Content-Type'))->toStartWith('text/html')
        ->and($r->headers->get('Link'))->toContain('/llms.txt')
        ->and($r->headers->get('Vary'))->toContain('Accept');
});

it('links terms and privacy pages from the footer and serves them', function () {
    get('/')->assertSee(route('legal.terms'), false)->assertSee(route('legal.privacy'), false);
    get('/terms')->assertOk();
    get('/privacy')->assertOk();
});

it('describes services and FAQs with their own schema types', function () {
    expect(get('/')->getContent())->toContain('"@type":"Service"');
    expect(get('/services/plumbing')->getContent())->toContain('FAQPage');
});

it('does not block AI crawlers in robots.txt', function () {
    $body = get('/robots.txt')->getContent();

    foreach (['GPTBot', 'ClaudeBot', 'Google-Extended'] as $bot) {
        expect($body)->toContain("User-agent: $bot\nContent-Signal:");
    }
    expect($body)->not->toContain("Disallow: /\n");
});

it('publishes an MCP server card', function () {
    $card = get('/.well-known/mcp/server-card.json')->assertOk()->json();

    expect($card['name'])->not->toBeEmpty()
        ->and($card['version'])->not->toBeEmpty()
        ->and($card['endpoint'])->toBe(route('mcp'))
        ->and($card['capabilities'])->toHaveKey('tools');
});

it('answers MCP initialize, tools/list and tools/call without a CSRF token', function () {
    $post = fn (array $m) => $this->postJson('/mcp', ['jsonrpc' => '2.0'] + $m);

    $post(['id' => 1, 'method' => 'initialize'])->assertOk()->assertJsonPath('result.serverInfo.version', '1.0.0');
    $names = collect($post(['id' => 2, 'method' => 'tools/list'])->json('result.tools'))->pluck('name');
    expect($names)->toContain('check_availability', 'list_services', 'get_business_info');

    $post(['id' => 3, 'method' => 'tools/call', 'params' => ['name' => 'check_availability', 'arguments' => ['date' => 'nope']]])
        ->assertJsonPath('result.isError', true);
    $post(['id' => 4, 'method' => 'tools/call', 'params' => ['name' => 'list_services']])
        ->assertJsonPath('result.content.0.type', 'text');
    $post(['id' => 5, 'method' => 'nope'])->assertJsonPath('error.code', -32601);
});

it('emits LocalBusiness as its own top-level JSON-LD node', function () {
    expect(get('/')->getContent())->toMatch('/\{"@context":"https:\/\/schema.org","@type":\["HomeAndConstructionBusiness","LocalBusiness"\]/');
});

it('includes sameAs links when profiles are configured', function () {
    config(['business.same_as' => ['https://www.facebook.com/example']]);

    expect(get('/')->getContent())->toContain('"sameAs":["https://www.facebook.com/example"]');
});

it('301-redirects legacy URLs to their replacements', function () {
    get('/all-about')->assertRedirect('/about')->assertStatus(301);
    get('/all-services')->assertRedirect('/services')->assertStatus(301);
    get('/facility')->assertRedirect('/contact')->assertStatus(301);
});

it('serves the new door repair and TV mounting pages with a cost FAQ', function () {
    get('/services/door-repair')->assertOk()->assertSee('Door installation and repair');
    get('/services/tv-mounting')->assertOk()->assertSee('cost in Kent, WA', false);
});

it('targets US English and the Kent WA market', function () {
    $html = get('/')->assertOk()->getContent();

    expect($html)->toContain('<html lang="en-US">')
        ->and($html)->toContain('hreflang="en-us"')
        ->and($html)->toContain('Kent, WA')
        ->and($html)->not->toContain('£')
        ->and($html)->not->toContain('Manchester');
});

it('has no UK-only claims on the public pages', function () {
    foreach (['/about', '/services', '/service-area', '/contact', '/gallery'] as $path) {
        $html = get($path)->assertOk()->getContent();
        expect($html)->not->toContain('£')->not->toContain('Checkatrade')->not->toContain('neighbour');
    }
});

it('prefills the booking form from the homepage callback form', function () {
    get('/booking?first_name=Sam&phone=2065550100&job_description=Door')
        ->assertOk()->assertSee('value="Sam"', false)->assertSee('Door');
});
