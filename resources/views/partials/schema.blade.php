@php
    $b = config('gilbey');
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'HomeAndConstructionBusiness',
        'name' => $b['name'],
        'legalName' => $b['legal_name'],
        'description' => $b['descriptor'],
        'url' => url('/'),
        'logo' => asset('images/brand/gilbey-mark.png'),
        'image' => asset('images/brand/og-default.png'),
        'email' => $b['email'],
        'telephone' => $b['phone'],
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => $b['locality'], 'addressRegion' => $b['region'], 'addressCountry' => 'US'],
        'areaServed' => \App\Models\ServiceArea::where('published', true)->orderBy('sort')->pluck('name')->map(fn ($n) => ['@type' => 'City', 'name' => $n])->values()->all(),
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
