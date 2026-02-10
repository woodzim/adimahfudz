<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="Puc3CFsrf75ru5WdfgLXjbv9hbW2JD4B6TOd0y2Qohw" />
    
    {{-- === CORE SEO === --}}
    <title>{{ $seo['title'] ?? 'Asosiasi Perusahaan Bongkar Muat Indonesia - ADI MAHFUDZ WUHADJI' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'ADI MAHFUDZ WUHADJI adalah Asosiasi Perusahaan Bongkar Muat Indonesia yang berfokus pada pengembangan industri bongkar muat nasional.' }}">
    <link rel="canonical" href="{{ $seo['url'] ?? url()->current() }}">

    {{-- === ROBOTS & CRAWLING === --}}
    <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">
    <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    
    {{-- === SOCIAL MEDIA (OPEN GRAPH) === --}}
    <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
    <meta property="og:url" content="{{ $seo['url'] ?? url()->current() }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'ADI MAHFUDZ WUHADJI - Bridging the Gap Between Industry Needs and Human Capital Competence.' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'ADI MAHFUDZ WUHADJI - Bridging the Gap Between Industry Needs and Human Capital Competence.' }}">
    <meta property="og:image" content="{{ $seo['image'] ?? asset('images/logoadimahfudz.png') }}">
    <meta property="og:site_name" content="ADI MAHFUDZ WUHADJI">
    
    {{-- Article-specific OG tags --}}
    @if(isset($seo['type']) && $seo['type'] === 'article')
        @if(isset($seo['published_time']))
            <meta property="article:published_time" content="{{ $seo['published_time'] }}">
        @endif
        @if(isset($seo['modified_time']))
            <meta property="article:modified_time" content="{{ $seo['modified_time'] }}">
        @endif
        @if(isset($seo['tags']))
            <meta property="article:tag" content="{{ $seo['tags'] }}">
        @endif
    @endif
    
    {{-- === TWITTER CARD === --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'ADI MAHFUDZ WUHADJI' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? 'ADI MAHFUDZ WUHADJI - Bridging the Gap Between Industry Needs and Human Capital Competence.' }}">
    <meta name="twitter:image" content="{{ $seo['image'] ?? asset('images/logoadimahfudz.png') }}">
    
    {{-- === ADDITIONAL SEO META TAGS === --}}
    <meta name="keywords" content="{{ $seo['keywords'] ?? 'bongkar muat, logistik, pelabuhan, indonesia, adi mahfudz, asosiasi' }}">
    <meta name="author" content="{{ $seo['author'] ?? 'ADI MAHFUDZ WUHADJI' }}">
    <meta http-equiv="content-language" content="id-ID">
    
    {{-- === FAVICON === --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    
    {{-- === FONTS === --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    {{-- JSON-LD Structured Data --}}
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => isset($seo['type']) && $seo['type'] === 'article' ? 'NewsArticle' : 'Organization',
            'name' => $seo['title'] ?? 'Adi Mahfudz Wuhadji',
            'url' => $seo['url'] ?? 'https://depalindo.com',
            'logo' => asset('images/logoadimahfudz.png'),
            'description' => $seo['description'] ?? 'Organisasi profesional yang menaungi perusahaan bongkar muat di seluruh Indonesia',
            'sameAs' => [
                'https://twitter.com/depalindo_id',
                'https://facebook.com/depalindo.id',
                'https://instagram.com/depalindo.id',
                'https://linkedin.com/company/depalindo'
            ]
        ];
        
        // Add article-specific schema
        if (isset($seo['type']) && $seo['type'] === 'article') {
            $schema['headline'] = $seo['title'] ?? '';
            $schema['image'] = [$seo['image'] ?? asset('images/logoadimahfudz.png')];
            if (isset($seo['published_time'])) {
                $schema['datePublished'] = $seo['published_time'];
            }
            if (isset($seo['modified_time'])) {
                $schema['dateModified'] = $seo['modified_time'];
            }
            $schema['author'] = [
                '@type' => 'Organization',
                'name' => $seo['author'] ?? 'ADI MAHFUDZ WUHADJI'
            ];
            $schema['publisher'] = [
                '@type' => 'Organization',
                'name' => 'ADI MAHFUDZ WUHADJI',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logoadimahfudz.png')
                ]
            ];
        }
    @endphp
    
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WT3HGKPZ9G"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-WT3HGKPZ9G');
    </script>
    
</head>

<body class="font-sans antialiased text-gray-900 bg-white">
    {{-- @if(app()->environment('local'))
        <div style="position: fixed; bottom: 10px; right: 10px; background: #f8f9fa; border: 1px solid #dee2e6; padding: 10px; z-index: 9999; font-size: 12px; max-width: 300px;">
            <strong>🔍 SEO Debug</strong>
            <hr style="margin: 5px 0;">
            <div>Title: <code>{{ $seo['title'] ?? 'NOT SET' }}</code></div>
            <div>URL: <code>{{ url()->current() }}</code></div>
            <div>Route: <code>{{ request()->route()->getName() ?? 'N/A' }}</code></div>
            <hr style="margin: 5px 0;">
            <a href="{{ url('/diagnose-seo') }}" style="font-size: 10px;">Full Debug</a>
        </div>
    @endif --}}
    <main>
        {{ $slot }}
    </main>
    
    <x-landing.footer />
    <x-search-overlay />
    @stack('scripts')
</body>
</html>