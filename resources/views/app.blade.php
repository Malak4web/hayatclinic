<!DOCTYPE html>
<html lang="{{ $seo['lang'] === 'ar' ? 'ar-EG' : 'en' }}" dir="{{ $seo['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="keywords" content="{{ $seo['keywords'] }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <meta name="googlebot" content="{{ $seo['robots'] }}">
    <meta name="author" content="عيادات الحياة لطب الأسنان | Al-Hayat Dental Clinics">
    <meta name="theme-color" content="#0A3D38">
    <meta name="geo.region" content="EG-GZ">
    <meta name="geo.placename" content="Sheikh Zayed, 6th of October, Mohandessin, Cairo, Egypt">
    <meta name="geo.position" content="30.0444;30.9756">
    <meta name="ICBM" content="30.0444, 30.9756">
@if (!empty($seo['googleVerification']))
    <meta name="google-site-verification" content="{{ $seo['googleVerification'] }}">
@endif

    <!-- Canonical & International hreflang -->
    <link rel="canonical" href="{{ $seo['canonical'] }}">
@if (!$seo['isAdmin'])
    <link rel="alternate" hreflang="ar-EG" href="{{ $seo['arUrl'] }}">
    <link rel="alternate" hreflang="ar" href="{{ $seo['arUrl'] }}">
    <link rel="alternate" hreflang="en" href="{{ $seo['enUrl'] }}">
    <link rel="alternate" hreflang="x-default" href="{{ $seo['arUrl'] }}">
@endif

    <!-- Open Graph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:type" content="{{ $seo['ogType'] }}">
    <meta property="og:site_name" content="{{ $seo['lang'] === 'ar' ? 'عيادات الحياة لطب الأسنان' : 'Al-Hayat Dental Clinics' }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta property="og:image" content="{{ $seo['ogImage'] }}">
    <meta property="og:image:alt" content="{{ $seo['lang'] === 'ar' ? 'عيادات الحياة لطب الأسنان — الشيخ زايد و6 أكتوبر والمهندسين' : 'Al-Hayat Dental Clinics — Sheikh Zayed, 6th of October & Mohandessin' }}">
    <meta property="og:locale" content="{{ $seo['lang'] === 'ar' ? 'ar_EG' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ $seo['lang'] === 'ar' ? 'en_US' : 'ar_EG' }}">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['ogImage'] }}">

    <!-- Icons, Manifest & AI Discovery -->
    <link rel="icon" type="image/jpeg" href="/images/official/logo-luxury.jpg">
    <link rel="apple-touch-icon" href="/images/official/logo-luxury.jpg">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="preload" as="image" href="/images/brand/reception-atelier.jpg" fetchpriority="high">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

@if (!empty($seo['jsonLd']))
    <!-- Structured Data Graph (SEO + Local SEO + GEO + AEO) -->
    <script type="application/ld+json">{!! json_encode($seo['jsonLd'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif

@if (!$seo['isAdmin'] && !empty($seo['ga4Id']))
    <!-- Google Analytics 4 (GA4) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $seo['ga4Id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        window.gtag = gtag;
        gtag('js', new Date());
        gtag('config', '{{ $seo['ga4Id'] }}', { send_page_view: true });
        document.addEventListener('click', function(e) {
            var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!a) return;
            var href = a.getAttribute('href') || '';
            if (href.indexOf('wa.me/') !== -1) {
                gtag('event', 'whatsapp_click', { link_url: href, page_path: location.pathname });
            } else if (href.indexOf('tel:') === 0) {
                gtag('event', 'phone_click', { phone_number: href.replace('tel:', ''), page_path: location.pathname });
            } else if (href.indexOf('maps.google.com') !== -1) {
                gtag('event', 'directions_click', { link_url: href, page_path: location.pathname });
            }
        }, { passive: true });
    </script>
@endif

@if (!$seo['isAdmin'] && !empty($seo['clarityId']))
    <!-- Microsoft Clarity (Heatmaps & Session Recordings) -->
    <script>
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "{{ $seo['clarityId'] }}");
    </script>
@endif

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/js/app.js'])
    @else
        <script type="module" src="/resources/js/app.js"></script>
    @endif
</head>
<body>
    <div id="app">
        {{-- Server-Rendered Semantic HTML for Search Engines, AI Crawlers (GEO/AEO) & Instant First Paint. Replaced seamlessly when Vue 3 mounts. --}}
        @if (!$seo['isAdmin'])
        <header style="padding:1.25rem 1.5rem;background:#FAF7F2;border-bottom:1px solid #E8DFD1;font-family:sans-serif;">
            <nav aria-label="Main Navigation" style="max-width:1120px;margin:0 auto;display:flex;flex-wrap:wrap;gap:1rem;align-items:center;justify-content:space-between;">
                <a href="{{ $seo['lang'] === 'en' ? '/en' : '/' }}" style="font-weight:700;color:#0A3D38;text-decoration:none;font-size:1.15rem;">
                    {{ $seo['lang'] === 'ar' ? 'عيادات الحياة لطب الأسنان' : 'Al-Hayat Dental Clinics' }}
                </a>
                <div style="display:flex;flex-wrap:wrap;gap:1rem;font-size:0.95rem;">
                    <a href="{{ $seo['lang'] === 'en' ? '/en' : '/' }}#services">{{ $seo['lang'] === 'ar' ? 'الخدمات' : 'Services' }}</a>
                    <a href="{{ $seo['lang'] === 'en' ? '/en' : '/' }}#doctors">{{ $seo['lang'] === 'ar' ? 'الأطباء' : 'Doctors' }}</a>
                    <a href="{{ $seo['lang'] === 'en' ? '/en' : '/' }}#branches">{{ $seo['lang'] === 'ar' ? 'الفروع' : 'Branches' }}</a>
                    <a href="{{ $seo['lang'] === 'en' ? '/en/dental-tourism' : '/dental-tourism' }}">{{ $seo['lang'] === 'ar' ? 'السياحة العلاجية' : 'Dental Tourism' }}</a>
                    <a href="{{ $seo['lang'] === 'en' ? '/en/faq' : '/faq' }}">{{ $seo['lang'] === 'ar' ? 'الأسئلة الشائعة' : 'FAQ' }}</a>
                    <a href="{{ $seo['lang'] === 'ar' ? $seo['enUrl'] : $seo['arUrl'] }}">{{ $seo['lang'] === 'ar' ? 'English' : 'العربية' }}</a>
                </div>
            </nav>
        </header>

        <main style="max-width:1120px;margin:0 auto;padding:2rem 1.5rem;font-family:sans-serif;color:#142826;line-height:1.7;">
            <section>
                <h1 style="font-size:2rem;color:#0A3D38;margin-bottom:0.75rem;">{{ $seo['h1'] }}</h1>
                <p style="font-size:1.05rem;max-width:760px;">{{ $seo['intro'] }}</p>
            </section>

            <section id="services" style="margin-top:2.5rem;">
                <h2>{{ $seo['lang'] === 'ar' ? 'تخصصات وخدمات عيادات الحياة لطب الأسنان' : 'Specialized Dental Treatments at Al-Hayat Dental Clinics' }}</h2>
                @foreach ($seo['clinicData']['services'] as $svc)
                    @php
                        $sSlug = $svc->slug ?? $svc['slug'];
                        $sName = $seo['lang'] === 'ar' ? ($svc->name_ar ?? $svc['name_ar']) : ($svc->name_en ?? $svc['name_en']);
                        $sDesc = $seo['lang'] === 'ar' ? ($svc->full_desc_ar ?? $svc['full_desc_ar'] ?? $svc->short_desc_ar ?? $svc['short_desc_ar']) : ($svc->full_desc_en ?? $svc['full_desc_en'] ?? $svc->short_desc_en ?? $svc['short_desc_en']);
                        $sDur = $seo['lang'] === 'ar' ? ($svc->duration_ar ?? $svc['duration_ar']) : ($svc->duration_en ?? $svc['duration_en']);
                    @endphp
                    <article style="margin-bottom:1.25rem;">
                        <h3><a href="{{ ($seo['lang'] === 'en' ? '/en' : '') . '/services/' . $sSlug }}">{{ $sName }}</a></h3>
                        <p>{{ $sDesc }} ({{ $sDur }})</p>
                    </article>
                @endforeach
            </section>

            <section id="doctors" style="margin-top:2.5rem;">
                <h2>{{ $seo['lang'] === 'ar' ? 'فريق الأطباء والاستشاريين (AACD & ESDI)' : 'Senior Dental Consultants (AACD & ESDI)' }}</h2>
                @foreach ($seo['clinicData']['doctors'] as $doc)
                    @php
                        $dName = $seo['lang'] === 'ar' ? ($doc->name_ar ?? $doc['name_ar']) : ($doc->name_en ?? $doc['name_en']);
                        $dTitle = $seo['lang'] === 'ar' ? ($doc->title_ar ?? $doc['title_ar']) : ($doc->title_en ?? $doc['title_en']);
                        $dBio = $seo['lang'] === 'ar' ? ($doc->bio_ar ?? $doc['bio_ar']) : ($doc->bio_en ?? $doc['bio_en']);
                    @endphp
                    <article style="margin-bottom:1rem;">
                        <h3>{{ $dName }} — {{ $dTitle }}</h3>
                        <p>{{ $dBio }}</p>
                    </article>
                @endforeach
            </section>

            <section id="branches" style="margin-top:2.5rem;">
                <h2>{{ $seo['lang'] === 'ar' ? 'فروع عيادات الحياة في الشيخ زايد و6 أكتوبر والمهندسين' : 'Our 3 Branches in Sheikh Zayed, 6th of October & Mohandessin' }}</h2>
                @foreach ($seo['clinicData']['branches'] as $b)
                    @php
                        $bSlug = $b->slug ?? $b['slug'];
                        $bName = $seo['lang'] === 'ar' ? ($b->name_ar ?? $b['name_ar']) : ($b->name_en ?? $b['name_en']);
                        $bAddr = $seo['lang'] === 'ar' ? ($b->address_ar ?? $b['address_ar']) : ($b->address_en ?? $b['address_en']);
                        $bHours = $seo['lang'] === 'ar' ? ($b->working_hours_ar ?? $b['working_hours_ar']) : ($b->working_hours_en ?? $b['working_hours_en']);
                        $bPhone = $b->phone ?? $b['phone'];
                    @endphp
                    <article style="margin-bottom:1rem;">
                        <h3><a href="{{ ($seo['lang'] === 'en' ? '/en' : '') . '/branches/' . $bSlug }}">{{ $bName }}</a></h3>
                        <p>{{ $bAddr }} — {{ $bHours }} — <a href="tel:{{ $bPhone }}">{{ $bPhone }}</a></p>
                    </article>
                @endforeach
            </section>

            <section id="faq" style="margin-top:2.5rem;">
                <h2>{{ $seo['lang'] === 'ar' ? 'الأسئلة الشائعة حول تجميل وزراعة الأسنان' : 'Frequently Asked Questions' }}</h2>
                @foreach (($seo['lang'] === 'ar' ? $seo['clinicData']['faqs_ar'] : $seo['clinicData']['faqs_en']) as $faq)
                    <details open style="margin-bottom:0.85rem;">
                        <summary style="font-weight:700;">{{ $faq['q'] }}</summary>
                        <p>{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </section>
        </main>
        @endif
    </div>
</body>
</html>
