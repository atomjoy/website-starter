@props(['seo' => null])

@php
	$seo = is_object($seo) ? $seo : null;
	
	$title = $seo?->title ?: \App\Models\Setting::meta_title(config('app.name'));
	$description = $seo?->description ?: \App\Models\Setting::meta_description('');
	$keywords = $seo?->keywords ?: \App\Models\Setting::meta_keywords('');
	$robots = $seo?->robots ?: 'index, follow';
	
	$page = request()->integer('page');
	
	if ($page > 1) {
		$title .= " - Strona {$page}";
		if ($description) {
			$description .= " (Strona {$page})";
		}
	}

	$defaultCanonical = url()->query(
		url()->current(),
		$page > 1 ? ['page' => $page] : []
	);

	$canonical = $seo?->canonical ?: $defaultCanonical;
	$ogTitle = $seo?->og_title ?: $title;
	$ogDescription = $seo?->og_description ?: $description;
	$ogType = $seo?->og_type ?? 'website';
	$ogImage = $seo?->og_image ?: (\App\Models\Setting::og_image() ? asset('storage/' . \App\Models\Setting::og_image()) : null);
@endphp

<!-- Tags -->
<title inertia>{{ $title }}</title>
@if($description)
	<meta name="description" content="{{ $description }}">
@endif
@if($keywords)
	<meta name="keywords" content="{{ $keywords }}">
@endif
<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="{{ $robots }}">

<!-- Open Graph -->
<meta property="og:title" content="{{ $ogTitle }}">
@if($ogDescription)
	<meta property="og:description" content="{{ $ogDescription }}">
@endif
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="{{ $ogType }}">
@if($ogImage)
	<meta property="og:image" content="{{ $ogImage }}">
@endif

<!-- X (Twitter) Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
@if($ogDescription)
	<meta name="twitter:description" content="{{ $ogDescription }}">
@endif
@if($ogImage)
	<meta name="twitter:image" content="{{ $ogImage }}">
@endif

<!-- Schema JSON-LD -->
@if(!empty($seo?->schema))
	<script type="application/ld+json">@json($seo->schema)</script>
@endif

@if(!empty($seo?->breadcrumbs))
	<script type="application/ld+json">@json($seo->breadcrumbs)</script>
@endif