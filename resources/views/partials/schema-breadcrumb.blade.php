{{-- Usage: @include('partials.schema-breadcrumb', ['crumbs' => ['Home' => url('/'), 'Services' => route('all-services')]]) --}}
@php
    $i = 0;
    $items = [];
    foreach ($crumbs as $name => $href) {
        $items[] = ['@type' => 'ListItem', 'position' => ++$i, 'name' => $name, 'item' => $href];
    }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
