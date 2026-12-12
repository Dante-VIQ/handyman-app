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
