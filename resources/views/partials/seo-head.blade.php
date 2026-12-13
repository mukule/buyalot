{{-- Server-side SEO tags built from the page's `seo` prop (App\Services\Seo\SeoMeta).
     Rendered by app.blade.php only when the Inertia SSR server did not answer, so crawlers
     always get a title, description, canonical and JSON-LD even if the node process is down.
     Mirrors SeoHead.vue: the `inertia` attributes let the client-side <Head> replace these
     tags on hydration instead of duplicating them. --}}
@php
    $seoTitle = trim($seo['title'] ?? '');
    $appName  = config('app.name');
    $fullTitle = $seoTitle !== '' ? "{$seoTitle} - {$appName}" : $appName;
    $seoImage = $seo['image'] ?? null;
@endphp
<title inertia>{{ $fullTitle }}</title>
<meta inertia="description" name="description" content="{{ $seo['description'] ?? '' }}">
<meta inertia="robots" name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">
<link inertia="canonical" rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

<meta inertia="og:type" property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta inertia="og:url" property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
<meta inertia="og:title" property="og:title" content="{{ $seoTitle }}">
<meta inertia="og:description" property="og:description" content="{{ $seo['description'] ?? '' }}">
@if ($seoImage)
<meta inertia="og:image" property="og:image" content="{{ $seoImage }}">
@endif
@if (! empty($seo['siteName']))
<meta inertia="og:site_name" property="og:site_name" content="{{ $seo['siteName'] }}">
@endif

<meta inertia="twitter:card" name="twitter:card" content="{{ $seoImage ? 'summary_large_image' : 'summary' }}">
<meta inertia="twitter:title" name="twitter:title" content="{{ $seoTitle }}">
<meta inertia="twitter:description" name="twitter:description" content="{{ $seo['description'] ?? '' }}">
@if ($seoImage)
<meta inertia="twitter:image" name="twitter:image" content="{{ $seoImage }}">
@endif

@foreach (($seo['jsonLd'] ?? []) as $ld)
<script type="application/ld+json" inertia>{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endforeach
