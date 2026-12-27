<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ClinicSeoService
{
    public function baseUrl(Request $request): string
    {
        $hostUrl = $request->getSchemeAndHttpHost();
        if (!empty($hostUrl) && !str_contains($hostUrl, 'localhost') && !str_contains($hostUrl, '127.0.0.1')) {
            // Enforce canonical HTTPS non-www host
            $normalized = preg_replace('#^http://#i', 'https://', $hostUrl);
            $normalized = preg_replace('#^https://www\.#i', 'https://', (string) $normalized);
            return rtrim((string) $normalized, '/');
        }

        return rtrim((string) config('app.url', $hostUrl ?: 'https://hayaclinic.com'), '/');
    }

    public function loadClinicData(): array
    {
        $branches = collect();
        $doctors = collect();
        $services = collect();
        $reviews = collect();

        try {
            if (Schema::hasTable('branches')) {
                $branches = Branch::where('is_active', true)->orderBy('sort_order')->get();
            }
            if (Schema::hasTable('doctors')) {
                $doctors = Doctor::with('branch')->orderBy('sort_order')->get();
            }
            if (Schema::hasTable('services')) {
                $services = Service::with('leadDoctor')->orderBy('sort_order')->get();
            }
            if (Schema::hasTable('reviews')) {
                $reviews = Review::where('is_published', true)->latest()->take(12)->get();
            }
        } catch (Throwable) {
            // Graceful fallback when DB is not yet initialized
        }

        if ($branches->isEmpty()) {
            $branches = collect($this->fallbackBranches());
        }
        if ($doctors->isEmpty()) {
            $doctors = collect($this->fallbackDoctors());
        }
        if ($services->isEmpty()) {
            $services = collect($this->fallbackServices());
        }

        return [
            'branches' => $branches,
            'doctors' => $doctors,
            'services' => $services,
            'reviews' => $reviews,
            'faqs_ar' => $this->globalFaqsAr(),
            'faqs_en' => $this->globalFaqsEn(),
        ];
    }

    public function buildPageSeo(Request $request): array
    {
        $baseUrl = $this->baseUrl($request);
        $path = '/' . ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }

        $isAdmin = str_starts_with($path, '/admin');
        $isEn = $path === '/en' || str_starts_with($path, '/en/');
        $lang = $isEn ? 'en' : 'ar';
        $dir = $isEn ? 'ltr' : 'rtl';
        $data = $this->loadClinicData();

        // Normalize path without language prefix for alternate matching
        $logicalPath = $path;
        if ($logicalPath === '/en' || $logicalPath === '/ar') {
            $logicalPath = '/';
        } elseif (str_starts_with($logicalPath, '/en/')) {
            $logicalPath = substr($logicalPath, 3);
        } elseif (str_starts_with($logicalPath, '/ar/')) {
            $logicalPath = substr($logicalPath, 3);
        }

        $arUrl = $logicalPath === '/' ? $baseUrl . '/' : $baseUrl . $logicalPath;
        $enUrl = $logicalPath === '/' ? $baseUrl . '/en' : $baseUrl . '/en' . $logicalPath;
        $canonical = $isEn ? $enUrl : $arUrl;

        $meta = $this->resolveRouteMeta($logicalPath, $lang, $baseUrl, $data);

        if ($isAdmin) {
            $meta['title'] = 'لوحة التحكم | عيادات الحياة لطب الأسنان';
            $meta['robots'] = 'noindex, nofollow, noarchive';
            $canonical = $baseUrl . '/admin';
        }

        $jsonLd = $isAdmin
            ? []
            : $this->buildJsonLdGraph($baseUrl, $canonical, $logicalPath, $lang, $meta, $data);

        return [
            'lang' => $lang,
            'dir' => $dir,
            'baseUrl' => $baseUrl,
            'canonical' => $canonical,
            'arUrl' => $arUrl,
            'enUrl' => $enUrl,
            'logicalPath' => $logicalPath,
            'isAdmin' => $isAdmin,
            'title' => $meta['title'],
            'description' => $meta['description'],
            'keywords' => $meta['keywords'],
            'robots' => $meta['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'ogImage' => $meta['ogImage'] ?? ($baseUrl . '/images/brand/reception-atelier.jpg'),
            'ogType' => $meta['ogType'] ?? 'website',
            'h1' => $meta['h1'],
            'intro' => $meta['intro'],
            'jsonLd' => $jsonLd,
            'clinicData' => $data,
            'googleVerification' => env('GOOGLE_SITE_VERIFICATION', 'l3CKqbu5pnavopktY_tAgfhjAzeTm78uIvlHbC0MGrs'),
            'ga4Id' => env('GA4_MEASUREMENT_ID', 'G-KPRL12ET68'),
            'clarityId' => env('CLARITY_PROJECT_ID', 'zzoui5be5t'),
        ];
    }

    private function resolveRouteMeta(string $logicalPath, string $lang, string $baseUrl, array $data): array
    {
        // Service detail landing route: /services/{slug}
        if (preg_match('#^/services/([a-z0-9-]+)$#i', $logicalPath, $m)) {
            $svc = $data['services']->first(fn ($s) => ($s->slug ?? $s['slug'] ?? '') === $m[1]);
            if ($svc) {
                $nameAr = $svc->name_ar ?? $svc['name_ar'];
                $nameEn = $svc->name_en ?? $svc['name_en'];
                $descAr = $svc->full_desc_ar ?? $svc['full_desc_ar'] ?? $svc->short_desc_ar ?? $svc['short_desc_ar'];
                $descEn = $svc->full_desc_en ?? $svc['full_desc_en'] ?? $svc->short_desc_en ?? $svc['short_desc_en'];
                $img = $svc->image_url ?? $svc['image_url'] ?? '/images/brand/reception-atelier.jpg';

                return [
                    'title' => $lang === 'ar'
                        ? "{$nameAr} في الشيخ زايد و6 أكتوبر والمهندسين | عيادات الحياة لطب الأسنان"
                        : "{$nameEn} in Sheikh Zayed, 6th of October & Mohandessin | Al-Hayat Dental Clinics",
                    'description' => $lang === 'ar' ? $descAr : $descEn,
                    'keywords' => $lang === 'ar'
                        ? "{$nameAr}, عيادات الحياة لطب الأسنان, عيادات حياة, الشيخ زايد, 6 أكتوبر, المهندسين, أفضل دكتور أسنان في مصر"
                        : "{$nameEn}, Al-Hayat Dental Clinics, Hayat Dental Clinics Egypt, Sheikh Zayed dentist, 6th of October dental clinic, Mohandessin",
                    'ogImage' => $baseUrl . $img,
                    'h1' => $lang === 'ar' ? "{$nameAr} — عيادات الحياة لطب الأسنان" : "{$nameEn} — Al-Hayat Dental Clinics",
                    'intro' => $lang === 'ar' ? $descAr : $descEn,
                    'breadcrumbName' => $lang === 'ar' ? $nameAr : $nameEn,
                ];
            }
        }

        // Branch detail landing route: /branches/{slug}
        if (preg_match('#^/branches/([a-z0-9-]+)$#i', $logicalPath, $m)) {
            $branch = $data['branches']->first(fn ($b) => ($b->slug ?? $b['slug'] ?? '') === $m[1]);
            if ($branch) {
                $nameAr = $branch->name_ar ?? $branch['name_ar'];
                $nameEn = $branch->name_en ?? $branch['name_en'];
                $addrAr = $branch->address_ar ?? $branch['address_ar'];
                $addrEn = $branch->address_en ?? $branch['address_en'];
                $phone = $branch->phone ?? $branch['phone'];

                return [
                    'title' => $lang === 'ar'
                        ? "عيادات الحياة لطب الأسنان — {$nameAr} ({$addrAr}) | احجز الآن"
                        : "Al-Hayat Dental Clinics — {$nameEn} ({$addrEn}) | Book Now",
                    'description' => $lang === 'ar'
                        ? "أفضل عيادة أسنان في {$nameAr} ({$addrAr}). ابتسامة هوليوود الرقمية، فينيرز E-Max السويسري، وزراعة الأسنان الموجهة 3D بإشراف استشاريي AACD و ESDI. للحجز: {$phone}."
                        : "Premier dental clinic at {$nameEn} ({$addrEn}). Digital Hollywood Smile, Swiss E-Max veneers, and 3D CBCT-guided implants by AACD & ESDI specialists. Call {$phone}.",
                    'keywords' => $lang === 'ar'
                        ? "عيادة أسنان {$nameAr}, دكتور أسنان {$nameAr}, {$addrAr}, عيادات الحياة لطب الأسنان, زراعة أسنان, فينيرز, ابتسامة هوليوود"
                        : "dentist {$nameEn}, dental clinic {$addrEn}, Al-Hayat Dental Clinics, Hollywood Smile Egypt, dental implants Cairo",
                    'ogImage' => $baseUrl . '/images/brand/reception-atelier.jpg',
                    'h1' => $lang === 'ar' ? "عيادات الحياة لطب الأسنان — {$nameAr}" : "Al-Hayat Dental Clinics — {$nameEn}",
                    'intro' => $lang === 'ar' ? "{$addrAr} — للحجز والتواصل المباشر: {$phone}" : "{$addrEn} — Direct Booking: {$phone}",
                    'breadcrumbName' => $lang === 'ar' ? $nameAr : $nameEn,
                ];
            }
        }

        // Dedicated Multi-Page Routes (/services, /doctors, /cases, /tourism, /booking, /branches)
        $staticRoutes = [
            '/services' => [
                'title_ar' => 'خدمات تجميل وزراعة الأسنان | ابتسامة هوليوود، فينيرز E-Max، زراعة 3D — عيادات الحياة',
                'title_en' => 'Cosmetic & Implant Dental Services | Hollywood Smile, E-Max Veneers & 3D Implants — Al-Hayat',
                'desc_ar' => 'تعرّف على جميع خدمات عيادات الحياة لطب الأسنان: ابتسامة هوليوود الرقمية، فينيرز E-Max السويسرية، زراعة الأسنان الموجهة CBCT، تبييض الليزر، تركيبات الزيركون، وعلاج الجذور الميكروسكوبي.',
                'desc_en' => 'Explore all treatments at Al-Hayat Dental Clinics: 3D Digital Hollywood Smile, Swiss E-Max veneers, CBCT-guided dental implants, cold-light laser whitening, Zirconia crowns, and microscopic endodontics.',
                'kw_ar' => 'خدمات طب الأسنان مصر, ابتسامة هوليوود, فينيرز E-Max, زراعة الأسنان الموجهة, تبييض الأسنان بالليزر, تركيبات الزيركون, علاج العصب',
                'kw_en' => 'dental services Egypt, Hollywood smile Cairo, E-Max veneers Egypt, 3D dental implants, laser teeth whitening, zirconia crowns',
                'h1_ar' => 'خدمات وتخصصات عيادات الحياة لطب الأسنان',
                'h1_en' => 'Dental Services & Treatments — Al-Hayat Dental Clinics',
                'crumb_ar' => 'الخدمات',
                'crumb_en' => 'Services',
            ],
            '/doctors' => [
                'title_ar' => 'فريق أطباء واستشاريي عيادات الحياة لطب الأسنان (أعضاء AACD & ESDI)',
                'title_en' => 'Senior Dental Specialists & Consultants (AACD & ESDI) | Al-Hayat Dental Clinics',
                'desc_ar' => 'تعرّف على نخبة استشاريي طب الأسنان في مصر: د. وسام الدين محمد (عضو AACD)، د. غسان محمد عوض (عضو ESDI)، ود. عمار حسن بخبرة تتجاوز 15 عاماً في التجميل والزراعة.',
                'desc_en' => 'Meet Egypt’s leading dental specialists: Dr. Wessam El-Din Mohamed (AACD), Dr. Ghassan Mohamed Awad (ESDI), and Dr. Ammar Hassan — over 15 years of aesthetic & implant excellence.',
                'kw_ar' => 'دكتور وسام الدين محمد, دكتور غسان محمد عوض, دكتور عمار حسن, أفضل دكتور أسنان في الشيخ زايد, أفضل دكتور زراعة أسنان في مصر',
                'kw_en' => 'Dr Wessam El-Din Mohamed, Dr Ghassan Mohamed Awad, Dr Ammar Hassan, best cosmetic dentist Egypt, AACD dentist Cairo',
                'h1_ar' => 'فريق الأطباء والاستشاريين — عيادات الحياة',
                'h1_en' => 'Our Senior Dental Consultants — Al-Hayat Dental Clinics',
                'crumb_ar' => 'الأطباء',
                'crumb_en' => 'Doctors',
            ],
            '/cases' => [
                'title_ar' => 'معرض نتائج قبل وبعد (حالات حقيقية بدون فلاتر) | عيادات الحياة لطب الأسنان',
                'title_en' => 'Real Before & After Dental Transformations | Al-Hayat Dental Clinics Egypt',
                'desc_ar' => 'شاهد نتائج حقيقية لحالات ابتسامة هوليوود، فينيرز E-Max السويسرية، وزراعة الأسنان في عيادات الحياة بدون فلاتر.',
                'desc_en' => 'Inspect authentic, unfiltered before-and-after Hollywood Smile, Swiss E-Max veneers, and dental implant transformations crafted at Al-Hayat Dental Clinics.',
                'kw_ar' => 'قبل وبعد ابتسامة هوليوود, نتائج فينيرز الأسنان, صور زراعة الأسنان قبل وبعد, حالات عيادات الحياة',
                'kw_en' => 'Hollywood smile before and after Egypt, E-Max veneers results Cairo, dental implants before after',
                'h1_ar' => 'معرض التحولات الحقيقية (قبل وبعد) — عيادات الحياة',
                'h1_en' => 'Real Before & After Smile Gallery — Al-Hayat Dental Clinics',
                'crumb_ar' => 'قبل وبعد',
                'crumb_en' => 'Before & After',
            ],
            '/tourism' => [
                'title_ar' => 'السياحة العلاجية لطب الأسنان في مصر | عيادات الحياة — القاهرة والشيخ زايد',
                'title_en' => 'Luxury Dental Tourism in Cairo, Egypt | Al-Hayat Dental Clinics (5-Day VIP Protocol)',
                'desc_ar' => 'احصل على ابتسامة هوليوود أو زراعة الأسنان في القاهرة خلال 5 إلى 7 أيام بأعلى الخامات السويسرية والألمانية مع استقبال وتنسيق كامل لضيوف الخليج وأوروبا.',
                'desc_en' => 'Transform your smile in Cairo in 5–7 days with Swiss E-Max veneers and 3D guided implants at Al-Hayat Dental Clinics. VIP concierge for Gulf, UK & European guests.',
                'kw_ar' => 'السياحة العلاجية في مصر, تجميل الأسنان في مصر للسعوديين, ابتسامة هوليوود في القاهرة, زراعة الأسنان في مصر للخليج',
                'kw_en' => 'dental tourism Egypt, Hollywood Smile Cairo, E-Max veneers Egypt, dental implants Cairo, best dentist in Egypt',
                'h1_ar' => 'السياحة العلاجية لطب الأسنان في مصر — عيادات الحياة',
                'h1_en' => 'Luxury Dental Tourism in Cairo — Al-Hayat Dental Clinics',
                'crumb_ar' => 'السياحة العلاجية',
                'crumb_en' => 'Dental Tourism',
            ],
            '/booking' => [
                'title_ar' => 'احجز موعدك الآن أونلاين | عيادات الحياة لطب الأسنان (الشيخ زايد، 6 أكتوبر، المهندسين)',
                'title_en' => 'Book Your Dental Appointment Online | Al-Hayat Dental Clinics Cairo',
                'desc_ar' => 'احجز موعدك فوراً في أقرب فرع لعيادات الحياة لطب الأسنان في الشيخ زايد (تريفيوم مول)، 6 أكتوبر (سيلا مول)، أو المهندسين (29 شارع شهاب) باختيار الطبيب والميعاد المناسب.',
                'desc_en' => 'Book your visit instantly online at Al-Hayat Dental Clinics in Sheikh Zayed, 6th of October, or Mohandessin. Select your specialist and live available time slot.',
                'kw_ar' => 'حجز دكتور أسنان الشيخ زايد, حجز عيادة أسنان 6 أكتوبر, حجز عيادة أسنان المهندسين, رقم عيادات الحياة للأسنان',
                'kw_en' => 'book dentist Sheikh Zayed, book dental clinic 6th of October, dentist appointment Cairo',
                'h1_ar' => 'احجز موعدك في عيادات الحياة لطب الأسنان',
                'h1_en' => 'Book Your Visit — Al-Hayat Dental Clinics',
                'crumb_ar' => 'احجز الآن',
                'crumb_en' => 'Book Now',
            ],
            '/branches' => [
                'title_ar' => 'فروع عيادات الحياة لطب الأسنان | الشيخ زايد، 6 أكتوبر، المهندسين — العناوين والأرقام',
                'title_en' => 'Al-Hayat Dental Clinics Branches | Sheikh Zayed, 6th of October & Mohandessin',
                'desc_ar' => 'عناوين وأرقام ومواعيد فروع عيادات الحياة لطب الأسنان: الشيخ زايد (تريفيوم مول — 01275369963)، 6 أكتوبر (سيلا مول — 01003388715)، والمهندسين (29 شارع شهاب — 01112250005).',
                'desc_en' => 'Locations, phone numbers, and hours for Al-Hayat Dental Clinics: Sheikh Zayed (Trivium Mall), 6th of October (Sila Mall), and Mohandessin (29 Shehab Street).',
                'kw_ar' => 'فروع عيادات الحياة للأسنان, عنوان عيادة أسنان تريفيوم مول الشيخ زايد, عيادة أسنان سيلا مول 6 أكتوبر, عيادة أسنان شارع شهاب المهندسين',
                'kw_en' => 'Al-Hayat Dental Clinics locations, dentist Trivium Mall Sheikh Zayed, dentist Sila Mall 6th of October, dentist Shehab Street Mohandessin',
                'h1_ar' => 'فروع عيادات الحياة في الشيخ زايد و6 أكتوبر والمهندسين',
                'h1_en' => 'Our 3 Branches in Greater Cairo & Giza',
                'crumb_ar' => 'الفروع',
                'crumb_en' => 'Branches',
            ],
        ];

        if (isset($staticRoutes[$logicalPath])) {
            $r = $staticRoutes[$logicalPath];
            return [
                'title' => $lang === 'ar' ? $r['title_ar'] : $r['title_en'],
                'description' => $lang === 'ar' ? $r['desc_ar'] : $r['desc_en'],
                'keywords' => $lang === 'ar' ? $r['kw_ar'] : $r['kw_en'],
                'ogImage' => $baseUrl . '/images/brand/reception-atelier.jpg',
                'h1' => $lang === 'ar' ? $r['h1_ar'] : $r['h1_en'],
                'intro' => $lang === 'ar' ? $r['desc_ar'] : $r['desc_en'],
                'breadcrumbName' => $lang === 'ar' ? $r['crumb_ar'] : $r['crumb_en'],
            ];
        }

        // E-E-A-T Medical Guides Hub & Articles (/guides, /guides/{slug})
        if ($logicalPath === '/guides') {
            return [
                'title' => $lang === 'ar'
                    ? 'الدليل الطبي الموثّق لطب الأسنان | ابتسامة هوليوود، فينيرز E-Max، زراعة 3D — عيادات الحياة'
                    : 'Clinical Dental Guides & Comparisons (AACD & ESDI) | Al-Hayat Dental Clinics Egypt',
                'description' => $lang === 'ar'
                    ? 'أدلة طبية موثّقة بمراجعة استشاريي عيادات الحياة (AACD و ESDI) حول الفرق بين فينيرز E-Max والزيركون، خطوات ابتسامة هوليوود الرقمية، زراعة الأسنان الموجهة CBCT، والسياحة العلاجية في مصر.'
                    : 'Evidence-based dental guides reviewed by Al-Hayat AACD & ESDI specialists covering E-Max vs Zirconia, Digital Hollywood Smile timelines, 3D CBCT implants, and Cairo dental tourism.',
                'keywords' => $lang === 'ar'
                    ? 'الفرق بين الفينيرز والزيركون, دليل ابتسامة هوليوود في مصر, زراعة الأسنان الموجهة CBCT, السياحة العلاجية لطب الأسنان في مصر, عيادات الحياة'
                    : 'E-Max vs Zirconia Egypt, Digital Hollywood Smile guide Cairo, 3D CBCT dental implants Egypt, Cairo dental tourism guide',
                'ogImage' => $baseUrl . '/images/brand/suite-atelier.jpg',
                'h1' => $lang === 'ar' ? 'مركز المعرفة الطبية — عيادات الحياة لطب الأسنان' : 'Clinical Dental Knowledge Hub — Al-Hayat Dental Clinics',
                'intro' => $lang === 'ar' ? 'مقالات وأدلة طبية دقيقة بإشراف استشاريي AACD و ESDI.' : 'Evidence-based clinical guides reviewed by AACD & ESDI specialists.',
                'breadcrumbName' => $lang === 'ar' ? 'الدليل الطبي' : 'Medical Guides',
            ];
        }

        if (preg_match('#^/guides/([a-z0-9-]+)$#i', $logicalPath, $m)) {
            $guide = collect($this->medicalGuidesMeta())->firstWhere('slug', $m[1]);
            if ($guide) {
                return [
                    'title' => $lang === 'ar' ? $guide['title_ar'] . ' | عيادات الحياة' : $guide['title_en'] . ' | Al-Hayat Dental Clinics',
                    'description' => $lang === 'ar' ? $guide['desc_ar'] : $guide['desc_en'],
                    'keywords' => $lang === 'ar' ? $guide['kw_ar'] : $guide['kw_en'],
                    'ogImage' => $baseUrl . '/images/brand/suite-atelier.jpg',
                    'ogType' => 'article',
                    'h1' => $lang === 'ar' ? $guide['title_ar'] : $guide['title_en'],
                    'intro' => $lang === 'ar' ? $guide['desc_ar'] : $guide['desc_en'],
                    'breadcrumbName' => $lang === 'ar' ? $guide['title_ar'] : $guide['title_en'],
                    'articleMeta' => $guide,
                ];
            }
        }

        // Dental Tourism alias landing route
        if ($logicalPath === '/dental-tourism') {
            return [
                'title' => $lang === 'ar'
                    ? 'السياحة العلاجية لطب الأسنان في مصر | عيادات الحياة — الشيخ زايد و6 أكتوبر والمهندسين'
                    : 'Luxury Dental Tourism in Cairo, Egypt | Al-Hayat Dental Clinics (AACD & ESDI)',
                'description' => $lang === 'ar'
                    ? 'احصل على ابتسامة هوليوود أو زراعة الأسنان في القاهرة خلال 5 إلى 7 أيام بأعلى الخامات السويسرية والألمانية مع استقبال وتنسيق كامل لضيوف الخليج وأوروبا.'
                    : 'Transform your smile in Cairo in 5–7 days with Swiss E-Max veneers and 3D guided implants at Al-Hayat Dental Clinics. VIP concierge for Gulf, UK & European guests.',
                'keywords' => $lang === 'ar'
                    ? 'السياحة العلاجية في مصر, تجميل الأسنان في مصر, ابتسامة هوليوود في القاهرة, زراعة الأسنان في مصر للسعوديين والخليج'
                    : 'dental tourism Egypt, Hollywood Smile Cairo, E-Max veneers Egypt, dental implants Cairo, best dentist in Egypt',
                'ogImage' => $baseUrl . '/images/brand/reception-atelier.jpg',
                'h1' => $lang === 'ar' ? 'السياحة العلاجية لطب الأسنان في مصر — عيادات الحياة' : 'Luxury Dental Tourism in Egypt — Al-Hayat Dental Clinics',
                'intro' => $lang === 'ar'
                    ? 'رعاية فندقية واستشاريون دوليون في القاهرة لضيوفنا من السعودية والإمارات والكويت وأوروبا.'
                    : 'Boutique clinical dentistry in Cairo for international patients from Saudi Arabia, UAE, Kuwait, UK, and Europe.',
                'breadcrumbName' => $lang === 'ar' ? 'السياحة العلاجية' : 'Dental Tourism',
            ];
        }

        // FAQ / AEO landing route
        if ($logicalPath === '/faq') {
            return [
                'title' => $lang === 'ar'
                    ? 'الأسئلة الشائعة عن ابتسامة هوليوود وزراعة الأسنان والفينيرز | عيادات الحياة'
                    : 'Dental FAQ: Hollywood Smile, Veneers & Implants in Egypt | Al-Hayat Dental Clinics',
                'description' => $lang === 'ar'
                    ? 'إجابات طبية دقيقة ومباشرة من استشاريي عيادات الحياة حول ابتسامة هوليوود، فينيرز E-Max، زراعة الأسنان بدون ألم، ومواعيد فروع الشيخ زايد و6 أكتوبر والمهندسين.'
                    : 'Direct clinical answers from Al-Hayat Dental Clinics specialists on Digital Hollywood Smile, Swiss E-Max veneers, 3D guided implants, and branch appointments.',
                'keywords' => $lang === 'ar'
                    ? 'أسئلة شائعة طب الأسنان, هل الفينيرز يضر الأسنان, كم تدوم ابتسامة هوليوود, هل زراعة الأسنان مؤلمة, عيادات الحياة'
                    : 'dental veneers FAQ Egypt, Hollywood smile duration, painless dental implants Cairo, Al-Hayat Dental Clinics FAQ',
                'ogImage' => $baseUrl . '/images/brand/reception-atelier.jpg',
                'h1' => $lang === 'ar' ? 'الأسئلة الشائعة — عيادات الحياة لطب الأسنان' : 'Frequently Asked Questions — Al-Hayat Dental Clinics',
                'intro' => $lang === 'ar'
                    ? 'كل ما تحتاج معرفته عن تجميل وزراعة الأسنان في عيادات الحياة.'
                    : 'Everything you need to know about cosmetic and implant dentistry at Al-Hayat Dental Clinics.',
                'breadcrumbName' => $lang === 'ar' ? 'الأسئلة الشائعة' : 'FAQ',
            ];
        }

        // Default Home (Arabic / English)
        return [
            'title' => $lang === 'ar'
                ? 'عيادات الحياة لطب الأسنان | أفضل عيادة أسنان في الشيخ زايد و6 أكتوبر والمهندسين'
                : 'Al-Hayat Dental Clinics Egypt | Luxury Hollywood Smile, Veneers & Implants in Cairo',
            'description' => $lang === 'ar'
                ? 'عيادات الحياة لطب الأسنان (عيادات حياة) — 15+ عاماً من الخبرة وتقييم 4.8★ على جوجل. ابتسامة هوليوود الرقمية، فينيرز E-Max السويسرية، زراعة الأسنان الموجهة 3D، وتبييض الليزر في الشيخ زايد (تريفيوم مول)، 6 أكتوبر (سيلا مول)، والمهندسين (29 شارع شهاب).'
                : 'Al-Hayat Dental Clinics (Hayat Dental Clinics) — 15+ years of clinical excellence & 4.8★ Google rating across Sheikh Zayed, 6th of October & Mohandessin. AACD & ESDI specialists in 3D Digital Hollywood Smile, Swiss E-Max veneers & CBCT-guided implants.',
            'keywords' => $lang === 'ar'
                ? 'عيادات الحياة لطب الأسنان, عيادات حياة لطب الأسنان, أفضل عيادة أسنان في الشيخ زايد, أفضل عيادة أسنان في 6 أكتوبر, عيادة أسنان المهندسين, ابتسامة هوليوود مصر, فينيرز E-Max, زراعة الأسنان الموجهة, تبييض الأسنان بالليزر, دكتور وسام الدين محمد, دكتور غسان محمد عوض, دكتور عمار حسن'
                : 'Al-Hayat Dental Clinics, Hayat Dental Clinics, best dentist in Sheikh Zayed, best dental clinic in 6th of October, dentist Mohandessin Cairo, Digital Hollywood Smile Egypt, Swiss E-Max veneers Cairo, 3D guided dental implants Egypt, dental tourism Cairo',
            'ogImage' => $baseUrl . '/images/brand/reception-atelier.jpg',
            'h1' => $lang === 'ar'
                ? 'عيادات الحياة لطب الأسنان — ابتسامتك الفاخرة تبدأ من هنا'
                : 'Al-Hayat Dental Clinics — Your Bespoke Smile Starts Here',
            'intro' => $lang === 'ar'
                ? 'تجربة طب أسنان هادئة ومصممة خصيصاً لك؛ خطط علاج رقمية دقيقة، عدسات E-Max السويسرية، وزراعة ثلاثية الأبعاد على يد نخبة من استشاريي AACD و ESDI في الشيخ زايد، 6 أكتوبر، والمهندسين.'
                : 'A serene boutique dental experience in Cairo: 3D digital smile design, Swiss E-Max veneers, and CBCT-guided implants led by AACD & ESDI specialists in Sheikh Zayed, 6th of October, and Mohandessin.',
            'breadcrumbName' => null,
        ];
    }

    private function buildJsonLdGraph(string $baseUrl, string $canonical, string $logicalPath, string $lang, array $meta, array $data): array
    {
        $orgId = $baseUrl . '/#organization';
        $websiteId = $baseUrl . '/#website';

        $branchGeo = [
            'sheikh-zayed' => ['lat' => 30.0444, 'lng' => 30.9756, 'locality' => 'Sheikh Zayed City', 'region' => 'Giza'],
            '6th-of-october' => ['lat' => 29.9723, 'lng' => 30.9438, 'locality' => '6th of October City', 'region' => 'Giza'],
            'mohandessin' => ['lat' => 30.0566, 'lng' => 31.2015, 'locality' => 'Mohandessin, Giza', 'region' => 'Giza'],
        ];

        $branchNodes = [];
        $branchRefs = [];
        foreach ($data['branches'] as $branch) {
            $slug = $branch->slug ?? $branch['slug'];
            $bId = $baseUrl . '/branches/' . $slug . '#clinic';
            $branchRefs[] = ['@id' => $bId];
            $geo = $branchGeo[$slug] ?? ['lat' => 30.0444, 'lng' => 31.2357, 'locality' => 'Cairo', 'region' => 'Cairo'];
            $phoneRaw = $branch->phone ?? $branch['phone'];
            $phoneIntl = str_starts_with($phoneRaw, '+') ? $phoneRaw : ('+20' . ltrim($phoneRaw, '0'));
            $opens = $slug === 'mohandessin' ? '13:00' : '12:00';

            $branchNodes[] = [
                '@type' => ['Dentist', 'MedicalClinic'],
                '@id' => $bId,
                'name' => $lang === 'ar'
                    ? 'عيادات الحياة لطب الأسنان — ' . ($branch->name_ar ?? $branch['name_ar'])
                    : 'Al-Hayat Dental Clinics — ' . ($branch->name_en ?? $branch['name_en']),
                'alternateName' => [
                    'عيادات حياة لطب الأسنان — ' . ($branch->name_ar ?? $branch['name_ar']),
                    'Hayat Dental Clinics — ' . ($branch->name_en ?? $branch['name_en']),
                ],
                'url' => $baseUrl . ($lang === 'en' ? '/en' : '') . '/branches/' . $slug,
                'image' => $baseUrl . '/images/brand/reception-atelier.jpg',
                'logo' => $baseUrl . '/images/official/logo-luxury.jpg',
                'telephone' => $phoneIntl,
                'priceRange' => '$$$',
                'currenciesAccepted' => 'EGP, USD, EUR, SAR, AED',
                'paymentAccepted' => 'Cash, Credit Card, Installments',
                'medicalSpecialty' => [
                    'https://schema.org/Dentistry',
                    'Cosmetic Dentistry',
                    'Dental Implants',
                    'Prosthodontics',
                    'Endodontics',
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $lang === 'ar' ? ($branch->address_ar ?? $branch['address_ar']) : ($branch->address_en ?? $branch['address_en']),
                    'addressLocality' => $geo['locality'],
                    'addressRegion' => $geo['region'],
                    'addressCountry' => 'EG',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $geo['lat'],
                    'longitude' => $geo['lng'],
                ],
                'hasMap' => $branch->map_url ?? $branch['map_url'],
                'openingHoursSpecification' => [
                    [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                        'opens' => $opens,
                        'closes' => '22:00',
                    ],
                ],
                'parentOrganization' => ['@id' => $orgId],
            ];
        }

        $doctorNodes = [];
        foreach ($data['doctors'] as $doc) {
            $slug = $doc->slug ?? $doc['slug'] ?? ('doctor-' . ($doc->id ?? $doc['id']));
            $avatar = $doc->avatar_url ?? $doc['avatar_url'] ?? '/images/official/interior-suite-enhanced.jpg';
            $doctorNodes[] = [
                '@type' => 'Physician',
                '@id' => $baseUrl . '/#doctor-' . $slug,
                'name' => $lang === 'ar' ? ($doc->name_ar ?? $doc['name_ar']) : ($doc->name_en ?? $doc['name_en']),
                'alternateName' => $lang === 'ar' ? ($doc->name_en ?? $doc['name_en']) : ($doc->name_ar ?? $doc['name_ar']),
                'jobTitle' => $lang === 'ar' ? ($doc->title_ar ?? $doc['title_ar']) : ($doc->title_en ?? $doc['title_en']),
                'description' => $lang === 'ar' ? ($doc->bio_ar ?? $doc['bio_ar']) : ($doc->bio_en ?? $doc['bio_en']),
                'image' => $baseUrl . $avatar,
                'medicalSpecialty' => 'https://schema.org/Dentistry',
                'knowsAbout' => [
                    'Digital Hollywood Smile',
                    'Swiss E-Max Porcelain Veneers',
                    '3D CBCT Guided Dental Implants',
                    'Microscopic Endodontics',
                    'Zirconia Crowns',
                ],
                'worksFor' => ['@id' => $orgId],
            ];
        }

        $serviceNodes = [];
        foreach ($data['services'] as $svc) {
            $slug = $svc->slug ?? $svc['slug'];
            $img = $svc->image_url ?? $svc['image_url'] ?? '/images/brand/reception-atelier.jpg';
            $serviceNodes[] = [
                '@type' => 'MedicalProcedure',
                '@id' => $baseUrl . '/services/' . $slug . '#procedure',
                'name' => $lang === 'ar' ? ($svc->name_ar ?? $svc['name_ar']) : ($svc->name_en ?? $svc['name_en']),
                'alternateName' => $lang === 'ar' ? ($svc->name_en ?? $svc['name_en']) : ($svc->name_ar ?? $svc['name_ar']),
                'description' => $lang === 'ar'
                    ? ($svc->full_desc_ar ?? $svc['full_desc_ar'] ?? $svc->short_desc_ar ?? $svc['short_desc_ar'])
                    : ($svc->full_desc_en ?? $svc['full_desc_en'] ?? $svc->short_desc_en ?? $svc['short_desc_en']),
                'url' => $baseUrl . ($lang === 'en' ? '/en' : '') . '/services/' . $slug,
                'image' => $baseUrl . $img,
                'procedureType' => 'https://schema.org/NoninvasiveProcedure',
                'relevantSpecialty' => [
                    '@type' => 'MedicalSpecialty',
                    'name' => 'Dentistry',
                ],
            ];
        }

        $faqs = $lang === 'ar' ? $data['faqs_ar'] : $data['faqs_en'];
        $faqEntities = [];
        foreach ($faqs as $faq) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }

        $reviewCount = max(56, $data['reviews']->count());
        $reviewNodes = [];
        foreach ($data['reviews']->take(5) as $rev) {
            $body = $lang === 'ar'
                ? ($rev->comment_ar ?? $rev['comment_ar'] ?? '')
                : ($rev->comment_en ?? $rev['comment_en'] ?? $rev->comment_ar ?? $rev['comment_ar'] ?? '');
            if ($body === '') {
                continue;
            }
            $reviewNodes[] = [
                '@type' => 'Review',
                'author' => [
                    '@type' => 'Person',
                    'name' => $rev->patient_name ?? $rev['patient_name'] ?? 'Verified Patient',
                ],
                'reviewRating' => [
                    '@type' => 'Rating',
                    'ratingValue' => (string) ($rev->rating ?? $rev['rating'] ?? 5),
                    'bestRating' => '5',
                    'worstRating' => '1',
                ],
                'reviewBody' => $body,
            ];
        }

        $breadcrumbs = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => $lang === 'ar' ? 'الرئيسية — عيادات الحياة لطب الأسنان' : 'Home — Al-Hayat Dental Clinics',
                'item' => $lang === 'en' ? $baseUrl . '/en' : $baseUrl . '/',
            ],
        ];
        if (!empty($meta['breadcrumbName'])) {
            $breadcrumbs[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $meta['breadcrumbName'],
                'item' => $canonical,
            ];
        }

        $orgNode = [
            '@type' => ['MedicalOrganization', 'Dentist'],
            '@id' => $orgId,
            'name' => $lang === 'ar' ? 'عيادات الحياة لطب الأسنان' : 'Al-Hayat Dental Clinics',
            'alternateName' => [
                'عيادات حياة لطب الأسنان',
                'عيادات الحياة للأسنان',
                'Hayat Dental Clinics',
                'Al-Hayat Dental Clinics Cairo',
            ],
            'url' => $baseUrl . '/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $baseUrl . '/images/official/logo-luxury.jpg',
            ],
            'image' => $baseUrl . '/images/brand/reception-atelier.jpg',
            'description' => $meta['description'],
            'telephone' => '+201275369963',
            'priceRange' => '$$$',
            'foundingDate' => '2011',
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Sheikh Zayed City'],
                ['@type' => 'City', 'name' => '6th of October City'],
                ['@type' => 'City', 'name' => 'Mohandessin'],
                ['@type' => 'City', 'name' => 'Cairo'],
                ['@type' => 'City', 'name' => 'Giza'],
                ['@type' => 'Country', 'name' => 'Egypt'],
                ['@type' => 'Country', 'name' => 'Saudi Arabia'],
                ['@type' => 'Country', 'name' => 'United Arab Emirates'],
                ['@type' => 'Country', 'name' => 'Kuwait'],
            ],
            'sameAs' => [
                'https://instagram.com/hayat_clinics',
                'https://linktr.ee/hayat.clinic',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+201275369963',
                    'contactType' => 'appointments',
                    'areaServed' => ['EG', 'SA', 'AE', 'KW', 'QA'],
                    'availableLanguage' => ['Arabic', 'English'],
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+201003388715',
                    'contactType' => 'appointments',
                    'areaServed' => 'EG',
                    'availableLanguage' => ['Arabic', 'English'],
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+201112250005',
                    'contactType' => 'appointments',
                    'areaServed' => 'EG',
                    'availableLanguage' => ['Arabic', 'English'],
                ],
            ],
            'department' => $branchRefs,
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.8',
                'bestRating' => '5',
                'worstRating' => '1',
                'reviewCount' => (string) $reviewCount,
            ],
        ];
        if (!empty($reviewNodes)) {
            $orgNode['review'] = $reviewNodes;
        }

        $graph = array_merge(
            [
                [
                    '@type' => 'WebSite',
                    '@id' => $websiteId,
                    'url' => $baseUrl . '/',
                    'name' => 'عيادات الحياة لطب الأسنان | Al-Hayat Dental Clinics',
                    'inLanguage' => ['ar-EG', 'en'],
                    'publisher' => ['@id' => $orgId],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $canonical . '#webpage',
                    'url' => $canonical,
                    'name' => $meta['title'],
                    'description' => $meta['description'],
                    'inLanguage' => $lang === 'ar' ? 'ar-EG' : 'en',
                    'isPartOf' => ['@id' => $websiteId],
                    'about' => ['@id' => $orgId],
                    'primaryImageOfPage' => [
                        '@type' => 'ImageObject',
                        'url' => $meta['ogImage'] ?? ($baseUrl . '/images/brand/reception-atelier.jpg'),
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $canonical . '#breadcrumb',
                    'itemListElement' => $breadcrumbs,
                ],
                $orgNode,
                [
                    '@type' => 'FAQPage',
                    '@id' => $canonical . '#faq',
                    'mainEntity' => $faqEntities,
                ],
            ],
            $branchNodes,
            $doctorNodes,
            $serviceNodes
        );

        if (!empty($meta['articleMeta'])) {
            $g = $meta['articleMeta'];
            $graph[] = [
                '@type' => ['MedicalWebPage', 'Article'],
                '@id' => $canonical . '#article',
                'headline' => $lang === 'ar' ? $g['title_ar'] : $g['title_en'],
                'description' => $lang === 'ar' ? $g['desc_ar'] : $g['desc_en'],
                'inLanguage' => $lang === 'ar' ? 'ar-EG' : 'en',
                'datePublished' => '2026-12-27',
                'dateModified' => '2026-12-27',
                'mainEntityOfPage' => ['@id' => $canonical . '#webpage'],
                'image' => $baseUrl . '/images/brand/suite-atelier.jpg',
                'author' => [
                    '@type' => 'Person',
                    'name' => $lang === 'ar' ? $g['author_ar'] : $g['author_en'],
                ],
                'reviewedBy' => [
                    '@type' => 'Person',
                    'name' => $lang === 'ar' ? $g['author_ar'] : $g['author_en'],
                ],
                'publisher' => ['@id' => $orgId],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    public function buildSitemapXml(Request $request): string
    {
        $baseUrl = $this->baseUrl($request);
        $data = $this->loadClinicData();
        $lastmod = now()->toAtomString();

        $entries = [
            [
                'ar' => $baseUrl . '/',
                'en' => $baseUrl . '/en',
                'priority' => '1.0',
                'changefreq' => 'weekly',
                'images' => [
                    ['loc' => $baseUrl . '/images/brand/reception-atelier.jpg', 'title' => 'عيادات الحياة لطب الأسنان — Al-Hayat Dental Clinics Reception'],
                    ['loc' => $baseUrl . '/images/official/logo-luxury.jpg', 'title' => 'Al-Hayat Dental Clinics Official Logo'],
                    ['loc' => $baseUrl . '/images/official/interior-suite-enhanced.jpg', 'title' => 'Al-Hayat Dental Clinics Luxury Treatment Suite'],
                ],
            ],
            [
                'ar' => $baseUrl . '/services',
                'en' => $baseUrl . '/en/services',
                'priority' => '0.95',
                'changefreq' => 'weekly',
                'images' => [
                    ['loc' => $baseUrl . '/images/official/service-hollywood-luxury.jpg', 'title' => 'Digital Hollywood Smile — Al-Hayat Dental Clinics'],
                    ['loc' => $baseUrl . '/images/official/service-implants.jpg', 'title' => '3D Guided Dental Implants — Al-Hayat Dental Clinics'],
                ],
            ],
            [
                'ar' => $baseUrl . '/doctors',
                'en' => $baseUrl . '/en/doctors',
                'priority' => '0.9',
                'changefreq' => 'monthly',
                'images' => [
                    ['loc' => $baseUrl . '/images/official/dr-wessam-real.jpg', 'title' => 'Dr. Wessam El-Din Mohamed — AACD Member'],
                    ['loc' => $baseUrl . '/images/official/dr-ghassan-real.jpg', 'title' => 'Dr. Ghassan Mohamed Awad — ESDI Member'],
                ],
            ],
            [
                'ar' => $baseUrl . '/cases',
                'en' => $baseUrl . '/en/cases',
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'images' => [
                    ['loc' => $baseUrl . '/images/official/ba-1-after.jpg', 'title' => 'Hollywood Smile Transformation — Al-Hayat Dental Clinics'],
                ],
            ],
            [
                'ar' => $baseUrl . '/tourism',
                'en' => $baseUrl . '/en/tourism',
                'priority' => '0.95',
                'changefreq' => 'monthly',
                'images' => [
                    ['loc' => $baseUrl . '/images/brand/suite-atelier.jpg', 'title' => 'Dental Tourism in Cairo — Al-Hayat Dental Clinics'],
                ],
            ],
            [
                'ar' => $baseUrl . '/branches',
                'en' => $baseUrl . '/en/branches',
                'priority' => '0.95',
                'changefreq' => 'monthly',
                'images' => [
                    ['loc' => $baseUrl . '/images/brand/reception-atelier.jpg', 'title' => 'Al-Hayat Dental Clinics — Sheikh Zayed, 6th of October & Mohandessin'],
                ],
            ],
            [
                'ar' => $baseUrl . '/booking',
                'en' => $baseUrl . '/en/booking',
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'images' => [],
            ],
            [
                'ar' => $baseUrl . '/faq',
                'en' => $baseUrl . '/en/faq',
                'priority' => '0.85',
                'changefreq' => 'monthly',
                'images' => [],
            ],
            [
                'ar' => $baseUrl . '/guides',
                'en' => $baseUrl . '/en/guides',
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'images' => [
                    ['loc' => $baseUrl . '/images/brand/suite-atelier.jpg', 'title' => 'Al-Hayat Dental Clinics Medical Guides'],
                ],
            ],
        ];

        foreach ($this->medicalGuidesMeta() as $guide) {
            $entries[] = [
                'ar' => $baseUrl . '/guides/' . $guide['slug'],
                'en' => $baseUrl . '/en/guides/' . $guide['slug'],
                'priority' => '0.88',
                'changefreq' => 'monthly',
                'images' => [],
            ];
        }

        foreach ($data['services'] as $svc) {
            $slug = $svc->slug ?? $svc['slug'];
            $img = $svc->image_url ?? $svc['image_url'] ?? null;
            $entries[] = [
                'ar' => $baseUrl . '/services/' . $slug,
                'en' => $baseUrl . '/en/services/' . $slug,
                'priority' => '0.9',
                'changefreq' => 'monthly',
                'images' => $img ? [['loc' => $baseUrl . $img, 'title' => ($svc->name_ar ?? $svc['name_ar']) . ' — ' . ($svc->name_en ?? $svc['name_en'])]] : [],
            ];
        }

        foreach ($data['branches'] as $branch) {
            $slug = $branch->slug ?? $branch['slug'];
            $entries[] = [
                'ar' => $baseUrl . '/branches/' . $slug,
                'en' => $baseUrl . '/en/branches/' . $slug,
                'priority' => '0.9',
                'changefreq' => 'monthly',
                'images' => [
                    ['loc' => $baseUrl . '/images/brand/reception-atelier.jpg', 'title' => ($branch->name_ar ?? $branch['name_ar']) . ' — Al-Hayat Dental Clinics'],
                ],
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:xhtml="http://www.w3.org/1999/xhtml"' . "\n";
        $xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        foreach ($entries as $entry) {
            foreach (['ar', 'en'] as $locKey) {
                $loc = $entry[$locKey];
                $xml .= "  <url>\n";
                $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
                $xml .= '    <lastmod>' . $lastmod . "</lastmod>\n";
                $xml .= '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
                $xml .= '    <priority>' . $entry['priority'] . "</priority>\n";
                $xml .= '    <xhtml:link rel="alternate" hreflang="ar-EG" href="' . htmlspecialchars($entry['ar'], ENT_XML1) . "\" />\n";
                $xml .= '    <xhtml:link rel="alternate" hreflang="ar" href="' . htmlspecialchars($entry['ar'], ENT_XML1) . "\" />\n";
                $xml .= '    <xhtml:link rel="alternate" hreflang="en" href="' . htmlspecialchars($entry['en'], ENT_XML1) . "\" />\n";
                $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($entry['ar'], ENT_XML1) . "\" />\n";
                foreach ($entry['images'] as $img) {
                    $xml .= "    <image:image>\n";
                    $xml .= '      <image:loc>' . htmlspecialchars($img['loc'], ENT_XML1) . "</image:loc>\n";
                    $xml .= '      <image:title>' . htmlspecialchars($img['title'], ENT_XML1) . "</image:title>\n";
                    $xml .= "    </image:image>\n";
                }
                $xml .= "  </url>\n";
            }
        }

        $xml .= "</urlset>\n";
        return $xml;
    }

    public function buildRobotsTxt(Request $request): string
    {
        $baseUrl = $this->baseUrl($request);

        return implode("\n", [
            '# Al-Hayat Dental Clinics (عيادات الحياة لطب الأسنان)',
            '# Search Engine, Answer Engine (AEO) & Generative Engine (GEO) Crawl Directives',
            '',
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /api/',
            '',
            '# Explicitly welcome AI Search & Answer Engines (GEO / AEO)',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /api/',
            '',
            'User-agent: GPTBot',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /api/',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /api/',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /api/',
            '',
            'User-agent: Google-Extended',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /api/',
            '',
            'User-agent: Applebot-Extended',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /api/',
            '',
            'Sitemap: ' . $baseUrl . '/sitemap.xml',
            '# LLM Knowledge Files: ' . $baseUrl . '/llms.txt and ' . $baseUrl . '/llms-full.txt',
            '',
        ]);
    }

    public function buildLlmsTxt(Request $request, bool $full = false): string
    {
        $baseUrl = $this->baseUrl($request);
        $data = $this->loadClinicData();

        $lines = [
            '# عيادات الحياة لطب الأسنان — Al-Hayat Dental Clinics (Hayat Dental Clinics)',
            '',
            '> Luxury boutique dental clinics in Egypt with 15+ years of clinical excellence, 4.8★ Google rating, 12,400+ happy smiles, and 3 premier branches across Sheikh Zayed, 6th of October, and Mohandessin. Led by AACD & ESDI specialist consultants.',
            '',
            '## Quick Facts (Entity Identity)',
            '- **Official Brand Name (Arabic):** عيادات الحياة لطب الأسنان (عيادات حياة لطب الأسنان)',
            '- **Official Brand Name (English):** Al-Hayat Dental Clinics (Hayat Dental Clinics)',
            '- **Website:** ' . $baseUrl . '/',
            '- **English Version:** ' . $baseUrl . '/en',
            '- **Clinical Accreditations:** AACD (American Academy of Cosmetic Dentistry) & ESDI (Egyptian Society of Oral Implantology) Members; European Class-B Sterilization',
            '- **Google Rating:** 4.8 / 5.0',
            '- **Experience:** 15+ years, 12,400+ smile transformations',
            '- **Languages Spoken:** Arabic (العربية) & English',
            '- **Dental Tourism:** VIP 5–7 day smile & implant itineraries for international patients from Saudi Arabia, UAE, Kuwait, Qatar, UK & Europe',
            '',
            '## 3 Branches in Greater Cairo & Giza',
        ];

        foreach ($data['branches'] as $b) {
            $slug = $b->slug ?? $b['slug'];
            $lines[] = sprintf(
                '- **%s (%s):** %s | %s — Tel/WhatsApp: +20%s | Hours: %s | URL: %s/branches/%s',
                $b->name_en ?? $b['name_en'],
                $b->name_ar ?? $b['name_ar'],
                $b->address_en ?? $b['address_en'],
                $b->address_ar ?? $b['address_ar'],
                ltrim((string) ($b->phone ?? $b['phone']), '0'),
                $b->working_hours_en ?? $b['working_hours_en'],
                $baseUrl,
                $slug
            );
        }

        $lines[] = '';
        $lines[] = '## Senior Dental Specialists';
        foreach ($data['doctors'] as $d) {
            $lines[] = sprintf(
                '- **%s (%s)** — %s (%s). %s (+%d years experience). %s',
                $d->name_en ?? $d['name_en'],
                $d->name_ar ?? $d['name_ar'],
                $d->title_en ?? $d['title_en'],
                $d->title_ar ?? $d['title_ar'],
                $d->credentials ?? $d['credentials'],
                (int) ($d->experience_years ?? $d['experience_years']),
                $full ? ($d->bio_en ?? $d['bio_en']) : ''
            );
        }

        $lines[] = '';
        $lines[] = '## Core Dental Treatments & Services';
        foreach ($data['services'] as $s) {
            $slug = $s->slug ?? $s['slug'];
            $lines[] = sprintf(
                '- **[%s / %s](%s/services/%s):** %s (Duration: %s | Visits: %s)',
                $s->name_en ?? $s['name_en'],
                $s->name_ar ?? $s['name_ar'],
                $baseUrl,
                $slug,
                $full ? ($s->full_desc_en ?? $s['full_desc_en'] ?? $s->short_desc_en ?? $s['short_desc_en']) : ($s->short_desc_en ?? $s['short_desc_en']),
                $s->duration_en ?? $s['duration_en'],
                $s->visits_en ?? $s['visits_en']
            );
        }

        $lines[] = '';
        $lines[] = '## Key Pages';
        $lines[] = '- [Arabic Homepage](' . $baseUrl . '/)';
        $lines[] = '- [English Homepage](' . $baseUrl . '/en)';
        $lines[] = '- [Dental Tourism in Egypt](' . $baseUrl . '/en/dental-tourism)';
        $lines[] = '- [Frequently Asked Questions (Arabic)](' . $baseUrl . '/faq)';
        $lines[] = '- [Frequently Asked Questions (English)](' . $baseUrl . '/en/faq)';
        $lines[] = '- [Clinical Dental Guides Hub (Arabic)](' . $baseUrl . '/guides)';
        $lines[] = '- [Clinical Dental Guides Hub (English)](' . $baseUrl . '/en/guides)';
        foreach ($this->medicalGuidesMeta() as $g) {
            $lines[] = '- [' . $g['title_en'] . '](' . $baseUrl . '/en/guides/' . $g['slug'] . ')';
        }
        $lines[] = '- [Full LLM Reference](' . $baseUrl . '/llms-full.txt)';
        $lines[] = '- [XML Sitemap](' . $baseUrl . '/sitemap.xml)';

        if ($full) {
            $lines[] = '';
            $lines[] = '## Direct Clinical Answers (AEO — English)';
            foreach ($data['faqs_en'] as $faq) {
                $lines[] = '### ' . $faq['q'];
                $lines[] = $faq['a'];
                $lines[] = '';
            }

            $lines[] = '## إجابات طبية مباشرة (AEO — العربية)';
            foreach ($data['faqs_ar'] as $faq) {
                $lines[] = '### ' . $faq['q'];
                $lines[] = $faq['a'];
                $lines[] = '';
            }
        }

        return implode("\n", $lines) . "\n";
    }

    public function globalFaqsAr(): array
    {
        return [
            [
                'q' => 'ما هي فروع عيادات الحياة لطب الأسنان ومواعيد العمل؟',
                'a' => 'تمتلك عيادات الحياة لطب الأسنان 3 فروع رئيسية في القاهرة والجيزة: فرع الشيخ زايد (تريفيوم مول، المحور المركزي — 01275369963)، وفرع 6 أكتوبر (سيلا مول — 01003388715)، وفرع المهندسين (29 شارع شهاب — 01112250005). مواعيد العمل من السبت إلى الخميس من 12 ظهراً (1 ظهراً بالمهندسين) حتى 10 مساءً.',
            ],
            [
                'q' => 'كم تستغرق ابتسامة هوليوود الرقمية في عيادات الحياة؟',
                'a' => 'تستغرق ابتسامة هوليوود الرقمية من 5 إلى 7 أيام فقط خلال 2 إلى 3 زيارات، وتشمل المسح الرقمي ثلاثي الأبعاد (3D Intraoral Scan)، وتجربة البروفة الحية (Mock-up) قبل أي تحضير، ثم تثبيت عدسات E-Max السويسرية الأصلية.',
            ],
            [
                'q' => 'هل الفينيرز أو ابتسامة هوليوود تضر الأسنان الطبيعية؟',
                'a' => 'لا؛ في عيادات الحياة نعتمد التحضير التحفظي المجهري (Minimally Invasive Prep) تحت التكبير للحفاظ على طبقة مينا الأسنان الطبيعية، مع استخدام عدسات E-Max السويسرية فائقة الرقة والمقاومة للتصبغات لمدة 10 إلى 15 عاماً وأكثر.',
            ],
            [
                'q' => 'هل زراعة الأسنان الموجهة ثلاثية الأبعاد (CBCT) مؤلمة؟',
                'a' => 'تتم زراعة الأسنان الموجهة بالأشعة ثلاثية الأبعاد CBCT تحت تخدير موضعي حديث بدون شق جراحي كبير وبلا ألم، وتستغرق الزرعة الواحدة 30 إلى 45 دقيقة فقط باستخدام زراعات سويسرية وألمانية معتمدة.',
            ],
            [
                'q' => 'ما الفرق بين عدسات الفينيرز (E-Max) وتيجان الزيركون؟',
                'a' => 'عدسات E-Max قشور خزفية فائقة الرقة تُستخدم لتجميل الأسنان الأمامية وإغلاق الفراغات وتوحيد اللون بشفافية طبيعية، بينما تيجان الزيركون متعددة الطبقات توفر متانة عالية لتعويض الأسنان المتضررة أو الضعيفة أو فوق الزراعات بدون معدن.',
            ],
            [
                'q' => 'هل توفر عيادات الحياة خدمات السياحة العلاجية لضيوف الخليج وأوروبا؟',
                'a' => 'نعم، نوفر برامج سياحة علاجية متكاملة في القاهرة خلال 5 إلى 7 أيام تشمل تخطيطاً مسبقاً قبل السفر، أولوية مواعيد متتالية، تنسيق الإقامة، ومتابعة مستمرة بعد العودة لضيوفنا من السعودية والإمارات والكويت وقطر وأوروبا.',
            ],
            [
                'q' => 'كم يستغرق تبييض الأسنان بالليزر وهل يسبب حساسية؟',
                'a' => 'تستغرق جلسة تبييض الأسنان بالليزر البارد 45 دقيقة فقط في زيارة واحدة وتمنح تفتيحاً آمناً حتى 8 درجات مع طبقة حماية كاملة للثة وجل فلورايد مهدئ يمنع الحساسية.',
            ],
            [
                'q' => 'كيف أحجز موعداً في عيادات الحياة لطب الأسنان؟',
                'a' => 'يمكنك الحجز الفوري عبر نموذج الحجز الإلكتروني على الموقع باختيار الفرع والخدمة والطبيب والميعاد المتاح، أو التواصل مباشرة عبر واتساب أو الهاتف مع فرع الشيخ زايد (01275369963) أو 6 أكتوبر (01003388715) أو المهندسين (01112250005).',
            ],
        ];
    }

    public function globalFaqsEn(): array
    {
        return [
            [
                'q' => 'Where are Al-Hayat Dental Clinics located in Egypt and what are the working hours?',
                'a' => 'Al-Hayat Dental Clinics operates 3 luxury branches in Greater Cairo & Giza: Sheikh Zayed (Trivium Mall, Central Axis — +201275369963), 6th of October City (Sila Mall — +201003388715), and Mohandessin (29 Shehab Street — +201112250005). Open Saturday to Thursday from 12:00 PM (1:00 PM in Mohandessin) to 10:00 PM.',
            ],
            [
                'q' => 'How long does a Digital Hollywood Smile take at Al-Hayat Dental Clinics?',
                'a' => 'A Digital Hollywood Smile is completed in 5 to 7 days across 2 to 3 visits, including 3D intraoral scanning, a live smile Mock-up preview before any tooth preparation, and final bonding of authentic Swiss E-Max veneers.',
            ],
            [
                'q' => 'Do porcelain E-Max veneers damage natural teeth?',
                'a' => 'No. Our AACD-accredited specialists follow conservative, magnified minimally invasive preparation protocols to preserve healthy tooth enamel while delivering stain-resistant Swiss E-Max veneers designed to last 10–15+ years.',
            ],
            [
                'q' => 'Are 3D CBCT-guided dental implants painful?',
                'a' => 'No. 3D CBCT-guided dental implant placement is performed comfortably under modern local anesthesia in 30–45 minutes per implant, avoiding large incisions and ensuring rapid recovery with Swiss and German titanium implants.',
            ],
            [
                'q' => 'What is the difference between E-Max veneers and Zirconia crowns?',
                'a' => 'E-Max porcelain veneers are ultra-thin cosmetic shells ideal for front teeth aesthetics, gaps, and shade enhancement with lifelike translucency, whereas multi-layered metal-free Zirconia crowns provide superior strength for heavily restored teeth, bridges, and dental implants.',
            ],
            [
                'q' => 'Do you offer Dental Tourism packages in Cairo for international patients?',
                'a' => 'Yes. Al-Hayat Dental Clinics offers dedicated 5–7 day dental tourism itineraries in Cairo for guests from Saudi Arabia, UAE, Kuwait, UK, and Europe, including remote pre-arrival planning, priority clinical scheduling, and post-treatment follow-up.',
            ],
            [
                'q' => 'How long does laser teeth whitening take and is it safe for sensitive teeth?',
                'a' => 'Cold-light laser teeth whitening takes 45 minutes in a single visit and brightens teeth up to 8 shades safely, using a protective gingival barrier and soothing mineral desensitizers.',
            ],
            [
                'q' => 'How can I book an appointment at Al-Hayat Dental Clinics?',
                'a' => 'You can book instantly online by selecting your preferred branch, treatment, specialist, and live time slot, or contact us directly via WhatsApp or phone for Sheikh Zayed (+201275369963), 6th of October (+201003388715), or Mohandessin (+201112250005).',
            ],
        ];
    }

    private function medicalGuidesMeta(): array
    {
        return [
            [
                'slug' => 'emax-veneers-vs-zirconia-crowns',
                'title_ar' => 'الفرق بين فينيرز E-Max السويسري وتيجان الزيركون: أيهما الأنسب لحالتك؟',
                'title_en' => 'Swiss E-Max Veneers vs. Zirconia Crowns: Which Is Right for Your Smile?',
                'desc_ar' => 'مقارنة طبية دقيقة بين عدسات E-Max السويسرية وتيجان الزيركون من حيث السُمك، الحفاظ على مينا الأسنان، الشفافية، والعمر الافتراضي في عيادات الحياة.',
                'desc_en' => 'A clinical comparison of Swiss E-Max porcelain veneers and multi-layered Zirconia crowns across thickness, enamel preservation, translucency, and longevity.',
                'kw_ar' => 'الفرق بين الفينيرز والزيركون, عدسات E-Max السويسرية, تيجان الزيركون, تجميل الأسنان مصر',
                'kw_en' => 'E-Max veneers vs Zirconia crowns, Swiss E-Max Egypt, cosmetic dentistry Cairo',
                'author_ar' => 'د. وسام الدين محمد',
                'author_en' => 'Dr. Wessam El-Din Mohamed',
            ],
            [
                'slug' => 'digital-hollywood-smile-guide-egypt',
                'title_ar' => 'دليل ابتسامة هوليوود الرقمية في مصر 2026: الخطوات، المدة، واختيار الدرجة الطبيعية',
                'title_en' => 'Digital Hollywood Smile in Egypt (2026 Guide): Steps, Timeline & Natural Shade Selection',
                'desc_ar' => 'كل ما تحتاج معرفته عن تصميم الابتسامة الرقمي 3D وبروفة Mock-up في الشيخ زايد و6 أكتوبر والمهندسين خلال 5 إلى 7 أيام.',
                'desc_en' => 'Complete guide to 3D Digital Smile Design and live Mock-up trial in Cairo completed in 5 to 7 days with Swiss E-Max veneers.',
                'kw_ar' => 'ابتسامة هوليوود في مصر, تصميم الابتسامة الرقمي 3D, بروفة Mock-up, أفضل عيادة ابتسامة هوليوود',
                'kw_en' => 'Digital Hollywood Smile Egypt, 3D Smile Design Cairo, Hollywood Smile timeline',
                'author_ar' => 'د. وسام الدين محمد',
                'author_en' => 'Dr. Wessam El-Din Mohamed',
            ],
            [
                'slug' => '3d-guided-dental-implants-egypt',
                'title_ar' => 'زراعة الأسنان الموجهة بالكمبيوتر 3D CBCT بدون ألم: البروتوكول ونسب النجاح',
                'title_en' => 'Painless 3D CBCT-Guided Dental Implants in Cairo: Protocol, Recovery & Success Rates',
                'desc_ar' => 'الفرق بين زراعة الأسنان التقليدية والزراعة الموجهة ثلاثية الأبعاد CBCT بقيادة استشاريي ESDI في مصر خلال 30 إلى 45 دقيقة.',
                'desc_en' => 'Why 3D CBCT computer-guided implantology led by ESDI specialists delivers faster healing, pinpoint accuracy, and over 98% success.',
                'kw_ar' => 'زراعة الأسنان الموجهة بالكمبيوتر, زراعة أسنان بدون ألم مصر, أشعة CBCT, دكتور غسان محمد عوض',
                'kw_en' => '3D CBCT dental implants Cairo, painless dental implants Egypt, ESDI implantologist',
                'author_ar' => 'د. غسان محمد عوض',
                'author_en' => 'Dr. Ghassan Mohamed Awad',
            ],
            [
                'slug' => 'dental-tourism-cairo-egypt-guide',
                'title_ar' => 'دليل السياحة العلاجية لطب الأسنان في القاهرة 2026 لضيوف السعودية والخليج وأوروبا',
                'title_en' => 'Luxury Dental Tourism in Cairo, Egypt (2026): 5-Day VIP Protocol for Gulf & European Guests',
                'desc_ar' => 'كيف تنجز ابتسامة هوليوود أو زراعة الأسنان في القاهرة خلال 5–7 أيام بنفس الخامات السويسرية وبوفر يصل إلى 70%.',
                'desc_en' => 'How international guests from Saudi Arabia, UAE, Kuwait, UK, and Europe complete Swiss-grade veneers or implants in Cairo in 5–7 days.',
                'kw_ar' => 'السياحة العلاجية لطب الأسنان في مصر, تجميل الأسنان في القاهرة للسعوديين, عيادة أسنان للخليجيين مصر',
                'kw_en' => 'dental tourism Cairo Egypt, luxury dentist Egypt for Saudi UAE UK patients',
                'author_ar' => 'فريق استشاريي عيادات الحياة',
                'author_en' => 'Al-Hayat Clinical Board',
            ],
        ];
    }

    private function fallbackBranches(): array
    {
        return [
            ['id' => 1, 'slug' => 'sheikh-zayed', 'name_ar' => 'فرع الشيخ زايد', 'name_en' => 'Sheikh Zayed Branch', 'address_ar' => 'الشيخ زايد، تريفيوم مول، المحور المركزي', 'address_en' => 'Sheikh Zayed, Trivium Mall, Central Axis', 'phone' => '01275369963', 'whatsapp' => '201275369963', 'working_hours_ar' => 'السبت - الخميس: ١٢:٠٠ ظهراً - ١٠:٠٠ مساءً', 'working_hours_en' => 'Sat – Thu: 12:00 PM – 10:00 PM', 'map_url' => 'https://maps.google.com/?q=Trivium+Mall+Sheikh+Zayed+Egypt'],
            ['id' => 2, 'slug' => '6th-of-october', 'name_ar' => 'فرع 6 أكتوبر', 'name_en' => '6th of October Branch', 'address_ar' => 'مدينة ٦ أكتوبر، سيلا مول', 'address_en' => '6th of October City, Sila Mall', 'phone' => '01003388715', 'whatsapp' => '201003388715', 'working_hours_ar' => 'السبت - الخميس: ١٢:٠٠ ظهراً - ١٠:٠٠ مساءً', 'working_hours_en' => 'Sat – Thu: 12:00 PM – 10:00 PM', 'map_url' => 'https://maps.google.com/?q=Sila+Mall+6th+of+October+Egypt'],
            ['id' => 3, 'slug' => 'mohandessin', 'name_ar' => 'فرع المهندسين', 'name_en' => 'Mohandessin Branch', 'address_ar' => 'المهندسين، ٢٩ شارع شهاب', 'address_en' => 'Mohandessin, 29 Shehab Street', 'phone' => '01112250005', 'whatsapp' => '201112250005', 'working_hours_ar' => 'السبت - الخميس: ١:٠٠ ظهراً - ١٠:٠٠ مساءً', 'working_hours_en' => 'Sat – Thu: 1:00 PM – 10:00 PM', 'map_url' => 'https://maps.google.com/?q=29+Shehab+Street+Mohandessin+Giza'],
        ];
    }

    private function fallbackDoctors(): array
    {
        return [
            ['id' => 1, 'slug' => 'dr-wessam-el-din', 'name_ar' => 'د. وسام الدين محمد', 'name_en' => 'Dr. Wessam El-Din Mohamed', 'title_ar' => 'أخصائي التركيبات الثابتة وعلاج الجذور', 'title_en' => 'Endodontist & Fixed Prosthodontist', 'bio_ar' => 'خبرة تمتد لأكثر من ١٥ عاماً في تصميم الابتسامة الرقمي والتركيبات الثابتة وعلاج الجذور الدقيق بدون ألم، عضو الأكاديمية الأمريكية لطب الأسنان التجميلي (AACD).', 'bio_en' => 'Over 15 years of clinical excellence in digital smile design, fixed prosthodontics, and painless microscopic endodontics. Member of AACD.', 'credentials' => 'AACD Member • Prosthodontics & Endodontics', 'experience_years' => 15, 'avatar_url' => '/images/official/dr-wessam-real.jpg'],
            ['id' => 2, 'slug' => 'dr-ghassan-awad', 'name_ar' => 'د. غسان محمد عوض', 'name_en' => 'Dr. Ghassan Mohamed Awad', 'title_ar' => 'أخصائي زراعة وجراحة الأسنان', 'title_en' => 'Oral Implantology Specialist', 'bio_ar' => 'عضو الجمعية المصرية لزراعة الأسنان (ESDI)، متخصص في الزراعة الموجهة ثلاثية الأبعاد (CBCT) وإعادة تأهيل الفم الكامل.', 'bio_en' => 'Member of ESDI, specializing in 3D CBCT-guided dental implants and full-mouth rehabilitation.', 'credentials' => 'ESDI Member • 3D Guided Implantology', 'experience_years' => 14, 'avatar_url' => '/images/official/dr-ghassan-real.jpg'],
            ['id' => 3, 'slug' => 'dr-ammar-hassan', 'name_ar' => 'د. عمار حسن', 'name_en' => 'Dr. Ammar Hassan', 'title_ar' => 'أخصائي تجميل الأسنان والفينيرز', 'title_en' => 'Cosmetic Dentistry & Veneers Specialist', 'bio_ar' => 'متخصص في تجميل الأسنان التحفظي بدون برد جائر للأسنان، مع تركيز كامل على المظهر الطبيعي المتناسق مع ملامح الوجه.', 'bio_en' => 'Dedicated to minimally invasive cosmetic dentistry and ultra-thin porcelain veneers.', 'credentials' => 'Cosmetic & Digital Smile Design', 'experience_years' => 11, 'avatar_url' => '/images/official/interior-suite-enhanced.jpg'],
        ];
    }

    private function fallbackServices(): array
    {
        return [
            ['id' => 1, 'slug' => 'hollywood-smile', 'name_ar' => 'ابتسامة هوليوود الرقمية', 'name_en' => 'Digital Hollywood Smile', 'short_desc_ar' => 'تصميم رقمي ثلاثي الأبعاد لابتسامتك قبل البدء، لتشاهد النتيجة النهائية وتجربها بنفسك.', 'short_desc_en' => '3D Digital Smile Design allowing you to preview and test-drive your bespoke smile before treatment begins.', 'full_desc_ar' => 'في عيادات الحياة نصمم ابتسامة هوليوود بما يناسب ملامح وجهك ولون بشرتك باستخدام أحدث عدسات E-Max السويسرية.', 'full_desc_en' => 'At Al-Hayat Dental Clinics, we craft bespoke Hollywood Smiles calibrated to your facial symmetry using Swiss E-Max ceramics.', 'duration_ar' => '٥ - ٧ أيام', 'duration_en' => '5 – 7 Days', 'visits_ar' => '٢ - ٣ زيارات', 'visits_en' => '2 – 3 Visits', 'image_url' => '/images/official/service-hollywood-luxury.jpg'],
            ['id' => 2, 'slug' => 'dental-veneers', 'name_ar' => 'فينيرز الأسنان (عدسات E-Max)', 'name_en' => 'Porcelain Dental Veneers', 'short_desc_ar' => 'قشور خزفية فائقة الرقة تعالج التصبغات والفراغات وتمنحك تناسقاً مثالياً بلمعة طبيعية.', 'short_desc_en' => 'Ultra-thin ceramic veneers correcting discoloration, gaps, and alignment with translucent brilliance.', 'full_desc_ar' => 'عدسات E-Max الألمانية والسويسرية مقاومة للتصبغات وتُصمم بدقة ميكرونية لإغلاق الفراغات وتوحيد لون الأسنان.', 'full_desc_en' => 'Crafted from premium German & Swiss E-Max porcelain, our stain-resistant veneers close gaps and refine tooth symmetry.', 'duration_ar' => '٥ أيام', 'duration_en' => '5 Days', 'visits_ar' => '٢ زيارات', 'visits_en' => '2 Visits', 'image_url' => '/images/official/service-veneers.jpg'],
            ['id' => 3, 'slug' => 'dental-implants', 'name_ar' => 'زراعة الأسنان الموجهة', 'name_en' => '3D Guided Dental Implants', 'short_desc_ar' => 'تعويض دائم للأسنان المفقودة باستخدام أشعة CBCT وزراعات سويسرية وألمانية بضمان مدى الحياة.', 'short_desc_en' => 'Permanent tooth replacement using 3D CBCT planning and Swiss/German titanium implants.', 'full_desc_ar' => 'نستخدم التخطيط الرقمي ثلاثي الأبعاد لوضع الزرعة بدقة متناهية بدون شق جراحي كبير وبأقل فترة تعافي ممكنة.', 'full_desc_en' => '3D CBCT digital guidance allows minimally invasive titanium implant placement with faster healing.', 'duration_ar' => '٣٠ - ٤٥ دقيقة للزرعة', 'duration_en' => '30 – 45 Mins', 'visits_ar' => '٢ - ٣ زيارات', 'visits_en' => '2 – 3 Visits', 'image_url' => '/images/official/service-implants.jpg'],
            ['id' => 4, 'slug' => 'cosmetic-whitening', 'name_ar' => 'تبييض الأسنان التجميلي بالليزر', 'name_en' => 'Cosmetic Laser Whitening', 'short_desc_ar' => 'تفتيح آمن وفوري لدرجة لون الأسنان حتى ٨ درجات في جلسة واحدة بدون حساسية.', 'short_desc_en' => 'Safe, instant whitening up to 8 shades brighter in a single 45-minute session.', 'full_desc_ar' => 'جلسة تبييض احترافية بالليزر البارد مع جل حماية اللثة ومضادات الحساسية لابتسامة مشرقة في ٤٥ دقيقة.', 'full_desc_en' => 'In-office cold-light laser whitening with gingival barrier protection and mineral desensitizers.', 'duration_ar' => '٤٥ دقيقة', 'duration_en' => '45 Minutes', 'visits_ar' => 'زيارة واحدة', 'visits_en' => '1 Visit', 'image_url' => '/images/official/service-whitening-luxury.jpg'],
            ['id' => 5, 'slug' => 'fixed-removable-restorations', 'name_ar' => 'التركيبات الثابتة والمتحركة (الزيركون)', 'name_en' => 'Fixed & Removable Restorations', 'short_desc_ar' => 'تيجان وجسور زيركون وإيماكس فائقة المتانة والجمال لاستعادة المضغ والمظهر الطبيعي.', 'short_desc_en' => 'Metal-free multi-layered Zirconia & E-Max crowns restoring natural function and aesthetics.', 'full_desc_ar' => 'تركيبات زيركون متعددة الطبقات بدون معدن لتفادي خطوط اللثة الداكنة مع مسح رقمي دقيق.', 'full_desc_en' => 'Biocompatible metal-free zirconia prosthetics crafted with digital precision for seamless gum aesthetics.', 'duration_ar' => '٤ - ٥ أيام', 'duration_en' => '4 – 5 Days', 'visits_ar' => '٢ زيارات', 'visits_en' => '2 Visits', 'image_url' => '/images/official/service-restorations.jpg'],
            ['id' => 6, 'slug' => 'endodontics-fillings', 'name_ar' => 'علاج الجذور والحشوات التجميلية', 'name_en' => 'Endodontics & Aesthetic Fillings', 'short_desc_ar' => 'علاج عصب دقيق في جلسة واحدة بأجهزة الروتاري وحشوات كمبوزيت مطابقة تماماً للون السن.', 'short_desc_en' => 'Single-visit rotary endodontics and invisible nano-composite fillings for lasting comfort.', 'full_desc_ar' => 'إنقاذ الأسنان الطبيعية بدون ألم باستخدام الروتاري الدقيق وأجهزة قياس الجذر الإلكترونية.', 'full_desc_en' => 'Painless single-session root canal care using rotary instrumentation and shade-matched composites.', 'duration_ar' => '٤٥ - ٦٠ دقيقة', 'duration_en' => '45 – 60 Minutes', 'visits_ar' => 'جلسة واحدة غالباً', 'visits_en' => 'Usually 1 Visit', 'image_url' => '/images/official/service-endo.jpg'],
        ];
    }
}
