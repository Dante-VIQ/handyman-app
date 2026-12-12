<?php

namespace App\Http\Controllers;

class SeoPageController extends Controller
{
    public function service(string $slug)
    {
        $service = config("services_catalog.$slug");
        abort_unless($service, 404);

        // Cost is the most common question; answered without inventing prices.
        $service['faqs'][] = [
            'How much does ' . mb_strtolower($service['name']) . ' cost in Kent, WA?',
            'It depends on the size and details of the job, so we give you a free estimate before any work starts. Book online or call ' . config('business.phone') . '.',
        ];

        return view('seo.service', ['slug' => $slug, 'service' => $service]);
    }

    public function city(string $slug)
    {
        $city = config("seo.cities.$slug");
        abort_unless($city, 404);

        return view('seo.city', [
            'slug' => $slug,
            'city' => $city,
            'indexable' => SitemapController::cityIsIndexable($city),
            'services' => config('services_catalog'),
        ]);
    }

    public function terms()
    {
        return view('seo.terms');
    }

    public function privacy()
    {
        return view('seo.privacy');
    }
}
