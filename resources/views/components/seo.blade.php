@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website', 'schema' => []])
@php
    $siteName = setting('general.site_name');
    $fullTitle = $title ? (str_contains($title, $siteName) ? $title : "$title | $siteName") : "$siteName | Construction, Architecture & Interior Design in Kenya";
    $description ??= 'ICONHOD (Iconic House of Designs) designs and builds homes, interiors, kitchens, container and modular homes across Kenya. One team from the entrance to the finish. Get a free quote on WhatsApp.';
    $image ??= asset('images/brand/og-default.jpg');
    $canonical = url()->current();
    $sameAs = collect(['instagram', 'tiktok', 'youtube', 'facebook', 'linkedin'])->map(fn ($k) => setting("social.$k"))->filter(fn ($u) => filled($u) && $u !== '#')->values();
    $business = [
        '@context' => 'https://schema.org',
        '@type' => 'HomeAndConstructionBusiness',
        'name' => $siteName.' (Iconic House of Designs)',
        'slogan' => setting('general.tagline'),
        'url' => url('/'),
        'logo' => asset('images/brand/logo-light.png'),
        'image' => $image,
        'telephone' => setting('contact.phone'),
        'email' => setting('contact.email'),
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Nairobi', 'addressCountry' => 'KE', 'streetAddress' => setting('contact.address')],
        'areaServed' => 'Kenya',
        'sameAs' => $sameAs,
    ];
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:locale" content="en_KE">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
<script type="application/ld+json">{!! json_encode($business, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@foreach ($schema as $block)
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org'] + $block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endforeach
