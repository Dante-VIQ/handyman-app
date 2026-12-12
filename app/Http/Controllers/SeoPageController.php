<?php

namespace App\Http\Controllers;

class SeoPageController extends Controller
{
    public function service(string $slug)
    {
        $service = config("services_catalog.$slug");
        abort_unless($service, 404);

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
