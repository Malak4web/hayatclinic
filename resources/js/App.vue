<template>
    <AdminDashboard v-if="currentPath === '/admin'" :lang="lang" @exit-admin="navigate('/')" />

    <MobileAppShell
        v-else-if="isMobile"
        :lang="lang"
        :t="t"
        :data="data"
        @toggle-lang="toggleLang"
    />

    <div v-else>
        <!-- Glassmorphic Sticky Header (Multi-Page Navigation) -->
        <header class="site-header" :class="{ 'is-scrolled': scrolled }">
            <div class="container header-inner">
                <a href="/" class="brand" @click.prevent="navigate('/')">
                    <img
                        src="/images/official/logo-luxury.jpg"
                        alt="عيادات الحياة لطب الأسنان"
                        class="brand-logo-img"
                    />
                    <div class="brand-text">
                        <span class="brand-name">{{ t.brandName }}</span>
                        <span class="brand-sub">{{ t.brandSub }}</span>
                    </div>
                </a>

                <nav aria-label="Primary">
                    <ul class="nav-links">
                        <li>
                            <a href="/" class="nav-link" :class="{ 'is-active': currentPath === '/' }" @click.prevent="navigate('/')">
                                {{ t.nav.home }}
                            </a>
                        </li>
                        <li>
                            <a href="/doctors" class="nav-link" :class="{ 'is-active': currentPath === '/doctors' }" @click.prevent="navigate('/doctors')">
                                {{ t.nav.doctors }}
                            </a>
                        </li>
                        <li>
                            <a href="/services" class="nav-link" :class="{ 'is-active': currentPath === '/services' }" @click.prevent="navigate('/services')">
                                {{ t.nav.services }}
                            </a>
                        </li>
                        <li>
                            <a href="/cases" class="nav-link" :class="{ 'is-active': currentPath === '/cases' }" @click.prevent="navigate('/cases')">
                                {{ t.nav.cases }}
                            </a>
                        </li>
                        <li>
                            <a href="/tourism" class="nav-link" :class="{ 'is-active': currentPath === '/tourism' }" @click.prevent="navigate('/tourism')">
                                {{ lang === 'ar' ? 'السياحة العلاجية' : 'Global Patients' }}
                            </a>
                        </li>
                        <li>
                            <a href="/branches" class="nav-link" :class="{ 'is-active': currentPath === '/branches' }" @click.prevent="navigate('/branches')">
                                {{ t.nav.branches }}
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="header-actions">
                    <button type="button" class="lang-toggle" @click="toggleLang">
                        {{ lang === 'ar' ? 'EN' : 'عربي' }}
                    </button>
                    <a href="/booking" class="btn btn--primary btn--sm" @click.prevent="navigate('/booking')">
                        {{ t.nav.book }}
                    </a>
                    <button type="button" class="mobile-menu-btn" @click="mobileOpen = !mobileOpen" aria-label="Menu">
                        ☰
                    </button>
                </div>
            </div>
        </header>

        <!-- Mobile Drawer -->
        <div v-if="mobileOpen" class="mobile-drawer" @click="mobileOpen = false">
            <a href="/" class="nav-link" @click.prevent="navigate('/')">{{ t.nav.home }}</a>
            <a href="/doctors" class="nav-link" @click.prevent="navigate('/doctors')">{{ t.nav.doctors }}</a>
            <a href="/services" class="nav-link" @click.prevent="navigate('/services')">{{ t.nav.services }}</a>
            <a href="/cases" class="nav-link" @click.prevent="navigate('/cases')">{{ t.nav.cases }}</a>
            <a href="/tourism" class="nav-link" @click.prevent="navigate('/tourism')">{{ lang === 'ar' ? 'السياحة العلاجية' : 'Global Patients' }}</a>
            <a href="/branches" class="nav-link" @click.prevent="navigate('/branches')">{{ t.nav.branches }}</a>
            <a href="/booking" class="btn btn--primary" @click.prevent="navigate('/booking')">{{ t.nav.book }}</a>
        </div>

        <!-- =================================================================
             PAGE 1: HOME (/) — Focused Flagship Showcase
             ================================================================= -->
        <main v-if="currentPath === '/'">
            <section class="hero">
                <div class="container hero-grid">
                    <div>
                        <span class="eyebrow">✦ {{ t.hero.badge }}</span>
                        <h1 class="hero-title editorial-title">
                            {{ t.hero.titleStart }}
                            <span class="accent">{{ t.hero.titleAccent }}</span>
                        </h1>
                        <p class="hero-desc">{{ t.hero.desc }}</p>

                        <div class="hero-ctas">
                            <a href="/booking" class="btn btn--primary" @click.prevent="navigate('/booking')">{{ t.hero.ctaBook }}</a>
                            <a href="/services" class="btn btn--gold" @click.prevent="navigate('/services')">{{ lang === 'ar' ? 'استكشف خدماتنا' : 'Explore Services' }}</a>
                            <a href="/tourism" class="btn btn--outline" @click.prevent="navigate('/tourism')">
                                ✈️ {{ lang === 'ar' ? 'زائر من الخارج؟' : 'Flying In?' }}
                            </a>
                        </div>

                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-value">+{{ data.clinic.years_experience }}</span>
                                <span class="stat-label">{{ t.hero.statYears }}</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ data.clinic.google_rating }} ★</span>
                                <span class="stat-label">{{ t.hero.statRating }}</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ data.branches.length || 3 }}</span>
                                <span class="stat-label">{{ t.hero.statBranches }}</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">+12K</span>
                                <span class="stat-label">{{ t.hero.statSmiles }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-visual">
                        <div class="hero-frame">
                            <img src="/images/brand/reception-atelier.jpg" alt="عيادات الحياة لطب الأسنان" />
                        </div>
                        <div class="hero-float-badge anim-float">
                            <span class="anim-spin-slow">✦</span>
                            <span>{{ t.hero.badgeFloat }}</span>
                        </div>
                        <div class="hero-float-card">
                            <div class="icon-circle anim-breathe">✦</div>
                            <div>
                                <strong style="display:block; font-size:0.92rem; color:var(--teal-900);">{{ t.hero.floatTitle }}</strong>
                                <span style="font-size:0.78rem; color:var(--ink-500);">{{ t.hero.floatSub }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Trust Pillars Strip -->
            <div class="trust-strip">
                <div class="container trust-grid">
                    <div v-for="(item, idx) in t.trust" :key="idx" class="trust-item">
                        <div class="trust-icon anim-float-sm">✦</div>
                        <div>
                            <strong>{{ item.title }}</strong>
                            <span>{{ item.sub }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Elevated FIRST Section: Dual Opposing Google Reviews Marquee -->
            <section class="section section--alt" style="overflow:hidden;">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">★★★★★ {{ t.reviews.eyebrow }}</span>
                        <h2 class="section-title editorial-title">{{ t.reviews.title }}</h2>
                        <p class="section-subtitle">{{ t.reviews.sub }}</p>
                    </div>
                </div>
                <ReviewsMarquee :reviews="data.reviews" :lang="lang" />
                <div class="container" style="text-align:center; margin-top:2.2rem;">
                    <button type="button" class="btn btn--primary" @click="navigate('/booking')">
                        {{ lang === 'ar' ? 'ابدأ تجربتك الآن — احجز موعدك' : 'Begin Your Experience — Book Now' }}
                    </button>
                </div>
            </section>

            <!-- Bento Luxury Experience Grid -->
            <section class="section">
                <div class="container">
                    <BentoExperienceGrid :lang="lang" />
                </div>
            </section>

            <!-- Medical Team Highlight -->
            <section class="section section--alt">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">{{ t.doctors.eyebrow }}</span>
                        <h2 class="section-title editorial-title">{{ t.doctors.title }}</h2>
                        <p class="section-subtitle">{{ t.doctors.sub }}</p>
                    </div>
                    <div class="grid-3">
                        <article v-for="doc in data.doctors" :key="doc.id" class="card doctor-card">
                            <div class="doctor-photo">
                                <img :src="doc.avatar_url || '/images/official/interior-suite-enhanced.jpg'" :alt="lang === 'ar' ? doc.name_ar : doc.name_en" />
                            </div>
                            <div class="doctor-body">
                                <span class="doctor-cred">{{ doc.credentials }} • +{{ doc.experience_years }} {{ t.doctors.yearsExp }}</span>
                                <h3 style="font-size:1.25rem; color:var(--teal-900); font-weight:800;">{{ lang === 'ar' ? doc.name_ar : doc.name_en }}</h3>
                                <p style="font-size:0.86rem; font-weight:700; color:var(--teal-700); margin-bottom:0.7rem;">{{ lang === 'ar' ? doc.title_ar : doc.title_en }}</p>
                                <div v-if="doctorQuote(doc.id)" style="padding:0.75rem 0.9rem; border-radius:12px; background:var(--bg-ivory); border-inline-start:3px solid var(--gold-500); margin-bottom:1rem; font-size:0.8rem; color:var(--ink-700);">
                                    <div style="color:var(--gold-500); font-size:0.74rem; margin-bottom:0.15rem;">★★★★★ • Google</div>
                                    <div>“{{ doctorQuote(doc.id)[lang] }}”</div>
                                    <strong style="display:block; font-size:0.74rem; color:var(--teal-950); margin-top:0.2rem;">— {{ doctorQuote(doc.id).author }}</strong>
                                </div>
                                <button type="button" class="btn btn--outline btn--sm" style="width:100%;" @click="jumpToBooking({ doctorId: doc.id, branchId: doc.primary_branch_id })">
                                    {{ t.doctors.bookDoctor }} {{ lang === 'ar' ? doc.name_ar : doc.name_en }}
                                </button>
                            </div>
                        </article>
                    </div>
                    <div style="text-align:center; margin-top:2rem;">
                        <button type="button" class="btn btn--outline" @click="navigate('/doctors')">
                            {{ lang === 'ar' ? 'تعرّف أكثر على الفريق الطبي ←' : 'Explore Full Medical Team →' }}
                        </button>
                    </div>
                </div>
            </section>

            <!-- Featured Services Preview (Top 3 + Link to /services) -->
            <section class="section">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">{{ t.services.eyebrow }}</span>
                        <h2 class="section-title editorial-title">{{ t.services.title }}</h2>
                        <p class="section-subtitle">{{ t.services.sub }}</p>
                    </div>
                    <div class="grid-3">
                        <article v-for="svc in data.services.slice(0, 3)" :key="svc.id" class="card service-card">
                            <div class="service-media">
                                <img :src="svc.image_url || '/images/official/interior-suite-enhanced.jpg'" :alt="lang === 'ar' ? svc.name_ar : svc.name_en" />
                                <span class="service-pill">{{ lang === 'ar' ? svc.visits_ar : svc.visits_en }}</span>
                            </div>
                            <div class="service-body">
                                <h3>{{ lang === 'ar' ? svc.name_ar : svc.name_en }}</h3>
                                <p>{{ lang === 'ar' ? svc.short_desc_ar : svc.short_desc_en }}</p>
                                <div class="service-actions">
                                    <button type="button" class="btn btn--outline btn--sm" style="flex:1;" @click="activeService = svc">{{ t.services.details }}</button>
                                    <button type="button" class="btn btn--primary btn--sm" style="flex:1;" @click="jumpToBooking({ serviceId: svc.id })">{{ t.services.bookThis }}</button>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div style="text-align:center; margin-top:2rem; display:flex; justify-content:center; gap:0.85rem; flex-wrap:wrap;">
                        <button type="button" class="btn btn--primary" @click="navigate('/services')">
                            {{ lang === 'ar' ? 'عرض جميع الخدمات والباقات ←' : 'View All Services & Packages →' }}
                        </button>
                        <button type="button" class="btn btn--outline" @click="navigate('/cases')">
                            {{ lang === 'ar' ? 'شاهد معرض قبل وبعد (٨ حالات) ←' : 'Explore Before & After Gallery →' }}
                        </button>
                    </div>
                </div>
            </section>

            <!-- Clinic Suite Showcase + Final CTA -->
            <section class="section section--alt" style="padding-block:3.5rem 5rem;">
                <div class="container">
                    <div class="clinic-showcase-banner">
                        <img src="/images/brand/suite-atelier.jpg" alt="جناح العلاج المعقم في عيادات الحياة لطب الأسنان" loading="lazy" decoding="async" />
                        <div class="clinic-showcase-overlay">
                            <span class="eyebrow eyebrow--dark">✦ {{ lang === 'ar' ? 'جولة داخل عيادات الحياة' : 'Inside Al-Hayat Dental Clinics' }}</span>
                            <h2 class="editorial-title" style="font-size:clamp(1.75rem, 3vw, 2.6rem); font-weight:700; margin-bottom:0.65rem;">
                                {{ lang === 'ar' ? 'مكان مصمم ليمنحك الهدوء والثقة التامة' : 'An Architectural Space Designed for Calm & Confidence' }}
                            </h2>
                            <p style="max-width:640px; color:rgba(255,255,255,0.86); margin-bottom:1.25rem;">
                                {{ lang === 'ar' ? 'غرف علاج معقمة بأحدث التقنيات الأوروبية وإضاءة هادئة وتجهيزات رقمية متكاملة في الشيخ زايد و6 أكتوبر والمهندسين.' : 'European Class-B sterilized suites with serene daylight and digital precision across Sheikh Zayed, 6th of October, and Mohandessin.' }}
                            </p>
                            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                                <button type="button" class="btn btn--gold" @click="navigate('/booking')">{{ t.hero.ctaBook }}</button>
                                <button type="button" class="btn btn--ghost-light" @click="navigate('/branches')">{{ t.nav.branches }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- AEO Clinical FAQ Section (Matches FAQPage JSON-LD for Google Rich Results & AI Search) -->
            <section id="faq" class="section" aria-labelledby="home-faq-heading">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">✦ {{ lang === 'ar' ? 'إجابات طبية دقيقة' : 'Direct Clinical Answers' }}</span>
                        <h2 id="home-faq-heading" class="section-title editorial-title">
                            {{ lang === 'ar' ? 'الأسئلة الشائعة حول تجميل وزراعة الأسنان' : 'Frequently Asked Questions' }}
                        </h2>
                        <p class="section-subtitle">
                            {{ lang === 'ar' ? 'إجابات مباشرة من استشاريي عيادات الحياة حول ابتسامة هوليوود، عدسات E-Max، زراعة الأسنان الموجهة، ومواعيد فروعنا.' : 'Clear, evidence-based answers from our AACD & ESDI specialists on Hollywood Smile, Swiss E-Max veneers, 3D implants, and branch appointments.' }}
                        </p>
                    </div>
                    <div style="max-width:860px; margin:0 auto; display:flex; flex-direction:column; gap:0.85rem;">
                        <details
                            v-for="(item, idx) in faqItems"
                            :key="idx"
                            class="card"
                            style="padding:1.15rem 1.35rem; cursor:pointer;"
                            :open="idx === 0"
                        >
                            <summary style="font-weight:800; font-size:1.02rem; color:var(--teal-900); list-style:none; display:flex; justify-content:space-between; align-items:center; gap:1rem;">
                                <span>{{ item.q }}</span>
                                <span style="color:var(--gold-600); font-size:1.1rem;" aria-hidden="true">✦</span>
                            </summary>
                            <p style="margin-top:0.75rem; font-size:0.93rem; line-height:1.8; color:var(--ink-600);">
                                {{ item.a }}
                            </p>
                        </details>
                    </div>
                </div>
            </section>
        </main>

        <!-- =================================================================
             PAGE 2: SERVICES & PACKAGES (/services)
             ================================================================= -->
        <main v-else-if="currentPath === '/services'">
            <section class="page-hero">
                <div class="container">
                    <div class="page-breadcrumb">
                        <button type="button" @click="navigate('/')">{{ t.nav.home }}</button>
                        <span>/</span>
                        <span>{{ t.nav.services }}</span>
                    </div>
                    <h1 class="section-title editorial-title">{{ t.services.title }}</h1>
                    <p class="section-subtitle" style="max-width:680px;">{{ t.services.sub }}</p>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="grid-3">
                        <article v-for="svc in data.services" :key="svc.id" class="card service-card">
                            <div class="service-media">
                                <img :src="svc.image_url || '/images/official/interior-suite-enhanced.jpg'" :alt="lang === 'ar' ? svc.name_ar : svc.name_en" />
                                <span class="service-pill">{{ lang === 'ar' ? svc.visits_ar : svc.visits_en }}</span>
                            </div>
                            <div class="service-body">
                                <h3>{{ lang === 'ar' ? svc.name_ar : svc.name_en }}</h3>
                                <p>{{ lang === 'ar' ? svc.short_desc_ar : svc.short_desc_en }}</p>
                                <div class="service-meta">
                                    <span>⏱ {{ lang === 'ar' ? svc.duration_ar : svc.duration_en }}</span>
                                    <span style="color:var(--gold-600);">✦ {{ lang === 'ar' ? 'خطة مخصصة بعد التقييم' : 'Tailored After Exam' }}</span>
                                </div>
                                <div class="service-actions">
                                    <button type="button" class="btn btn--outline btn--sm" style="flex:1;" @click="activeService = svc">{{ t.services.details }}</button>
                                    <button type="button" class="btn btn--primary btn--sm" style="flex:1;" @click="jumpToBooking({ serviceId: svc.id })">{{ t.services.bookThis }}</button>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section section--alt">
                <div class="container">
                    <CostInstallmentCalculator :lang="lang" :branches="data.branches" @book-quote="jumpToBooking" />
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">{{ t.packages.eyebrow }}</span>
                        <h2 class="section-title editorial-title">{{ t.packages.title }}</h2>
                        <p class="section-subtitle">{{ t.packages.sub }}</p>
                    </div>
                    <div class="grid-3">
                        <article v-for="pkg in data.packages" :key="pkg.id" class="card package-card" :class="{ 'is-popular': pkg.is_popular }">
                            <span v-if="pkg.badge_ar" class="package-badge">{{ lang === 'ar' ? pkg.badge_ar : pkg.badge_en }}</span>
                            <h3 style="font-size:1.35rem; font-weight:800; margin-bottom:0.35rem;">{{ lang === 'ar' ? pkg.name_ar : pkg.name_en }}</h3>
                            <p style="font-size:0.9rem; opacity:0.82;">{{ lang === 'ar' ? pkg.subtitle_ar : pkg.subtitle_en }}</p>
                            <div class="package-price">{{ lang === 'ar' ? pkg.price_label_ar : pkg.price_label_en }}</div>
                            <ul class="feature-list">
                                <li v-for="(feat, i) in (lang === 'ar' ? pkg.features_ar : pkg.features_en)" :key="i">
                                    <span class="check-dot">✓</span>
                                    <span>{{ feat }}</span>
                                </li>
                            </ul>
                            <button type="button" class="btn" :class="pkg.is_popular ? 'btn--gold' : 'btn--primary'" style="width:100%;" @click="jumpToBooking({ notes: lang === 'ar' ? pkg.name_ar : pkg.name_en })">
                                {{ t.packages.choose }}
                            </button>
                        </article>
                    </div>
                </div>
            </section>
        </main>

        <!-- =================================================================
             PAGE 3: DOCTORS & IDENTITY (/doctors)
             ================================================================= -->
        <main v-else-if="currentPath === '/doctors'">
            <section class="page-hero">
                <div class="container">
                    <div class="page-breadcrumb">
                        <button type="button" @click="navigate('/')">{{ t.nav.home }}</button>
                        <span>/</span>
                        <span>{{ t.nav.doctors }}</span>
                    </div>
                    <h1 class="section-title editorial-title">{{ t.doctors.title }}</h1>
                    <p class="section-subtitle" style="max-width:680px;">{{ t.doctors.sub }}</p>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="grid-3">
                        <article v-for="doc in data.doctors" :key="doc.id" class="card doctor-card">
                            <div class="doctor-photo">
                                <img :src="doc.avatar_url || '/images/official/interior-suite-enhanced.jpg'" :alt="lang === 'ar' ? doc.name_ar : doc.name_en" />
                            </div>
                            <div class="doctor-body">
                                <span class="doctor-cred">{{ doc.credentials }} • +{{ doc.experience_years }} {{ t.doctors.yearsExp }}</span>
                                <h3 style="font-size:1.25rem; color:var(--teal-900); font-weight:800;">{{ lang === 'ar' ? doc.name_ar : doc.name_en }}</h3>
                                <p style="font-size:0.86rem; font-weight:700; color:var(--teal-700); margin-bottom:0.7rem;">{{ lang === 'ar' ? doc.title_ar : doc.title_en }}</p>
                                <p style="font-size:0.88rem; color:var(--ink-500); margin-bottom:0.9rem; flex:1;">{{ lang === 'ar' ? doc.bio_ar : doc.bio_en }}</p>
                                <div v-if="doctorQuote(doc.id)" style="padding:0.75rem 0.9rem; border-radius:12px; background:var(--bg-ivory); border-inline-start:3px solid var(--gold-500); margin-bottom:1rem; font-size:0.8rem; color:var(--ink-700);">
                                    <div style="color:var(--gold-500); font-size:0.74rem; margin-bottom:0.15rem;">★★★★★ • Google</div>
                                    <div>“{{ doctorQuote(doc.id)[lang] }}”</div>
                                    <strong style="display:block; font-size:0.74rem; color:var(--teal-950); margin-top:0.2rem;">— {{ doctorQuote(doc.id).author }}</strong>
                                </div>
                                <button type="button" class="btn btn--primary btn--sm" style="width:100%;" @click="jumpToBooking({ doctorId: doc.id, branchId: doc.primary_branch_id })">
                                    {{ t.doctors.bookDoctor }} {{ lang === 'ar' ? doc.name_ar : doc.name_en }}
                                </button>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section section--alt" style="overflow:hidden;">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">★★★★★ {{ t.reviews.eyebrow }}</span>
                        <h2 class="section-title editorial-title">{{ t.reviews.title }}</h2>
                    </div>
                </div>
                <ReviewsMarquee :reviews="data.reviews" :lang="lang" />
            </section>
        </main>

        <!-- =================================================================
             PAGE 4: BEFORE & AFTER GALLERY + SMILE QUIZ (/cases)
             ================================================================= -->
        <main v-else-if="currentPath === '/cases'">
            <section class="page-hero">
                <div class="container">
                    <div class="page-breadcrumb">
                        <button type="button" @click="navigate('/')">{{ t.nav.home }}</button>
                        <span>/</span>
                        <span>{{ t.nav.cases }}</span>
                    </div>
                    <h1 class="section-title editorial-title">{{ t.cases.title }}</h1>
                    <p class="section-subtitle" style="max-width:680px;">{{ t.cases.sub }}</p>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="filter-tabs">
                        <button v-for="cat in caseCategories" :key="cat" type="button" class="filter-tab" :class="{ 'is-active': activeCaseFilter === cat }" @click="activeCaseFilter = cat">
                            {{ t.cases.filters[cat] }}
                        </button>
                    </div>

                    <div class="grid-3">
                        <article v-for="c in filteredCases" :key="c.id" class="card ba-card">
                            <BeforeAfterSlider :before-image="c.before_image_url" :after-image="c.after_image_url" :before-label="t.cases.before" :after-label="t.cases.after" />
                            <div class="ba-info">
                                <strong style="display:block; font-size:1.05rem; color:var(--teal-900); margin-bottom:0.4rem;">{{ lang === 'ar' ? c.title_ar : c.title_en }}</strong>
                                <p style="font-size:0.88rem; color:var(--ink-500); margin-bottom:1rem;">{{ lang === 'ar' ? c.summary_ar : c.summary_en }}</p>
                                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
                                    <span v-if="c.doctor" style="font-size:0.82rem; font-weight:700; color:var(--teal-800);">{{ lang === 'ar' ? c.doctor.name_ar : c.doctor.name_en }}</span>
                                    <button type="button" class="btn btn--outline btn--sm" @click="jumpToBooking({ notes: lang === 'ar' ? c.title_ar : c.title_en })">{{ t.cases.bookSimilar }}</button>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section section--alt">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">{{ t.quiz.eyebrow }}</span>
                        <h2 class="section-title editorial-title">{{ t.quiz.title }}</h2>
                        <p class="section-subtitle">{{ t.quiz.sub }}</p>
                    </div>
                    <SmileAdvisorQuiz :lang="lang" :t="t" @book-recommended="handleQuizRecommendation" />
                </div>
            </section>
        </main>

        <!-- =================================================================
             PAGE 5: GLOBAL DENTAL TOURISM (/tourism)
             ================================================================= -->
        <main v-else-if="currentPath === '/tourism'">
            <section class="section section--dark" style="padding-top:4rem;">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow eyebrow--dark">✈️ {{ lang === 'ar' ? 'وجهة عالمية لطب الأسنان في القاهرة' : 'International Dental Destination — Cairo' }}</span>
                        <h1 class="section-title editorial-title">
                            {{ lang === 'ar' ? 'ابتسامة بمواصفات سويسرية.. في قلب القاهرة' : 'Swiss-Grade Dentistry in the Heart of Cairo' }}
                        </h1>
                        <p class="section-subtitle">
                            {{ lang === 'ar' ? 'نستقبل ضيوفنا من الخليج وأوروبا وأمريكا بخطة علاجية دقيقة في ٥ أيام فقط مع جواز الضمان السويسري.' : 'Welcoming international guests from the Gulf, Europe, and North America with a precision 5-day VIP smile protocol.' }}
                        </p>
                    </div>
                    <GlobalTourismHub :lang="lang" :branches="data.branches" />
                </div>
            </section>

            <section class="section section--alt" style="overflow:hidden;">
                <div class="container">
                    <div class="section-header section-header--center">
                        <span class="eyebrow">★★★★★ {{ t.reviews.eyebrow }}</span>
                        <h2 class="section-title editorial-title">{{ t.reviews.title }}</h2>
                    </div>
                </div>
                <ReviewsMarquee :reviews="data.reviews" :lang="lang" />
            </section>
        </main>

        <!-- =================================================================
             PAGE 6: SMART BOOKING (/booking)
             ================================================================= -->
        <main v-else-if="currentPath === '/booking'">
            <section class="page-hero">
                <div class="container">
                    <div class="page-breadcrumb">
                        <button type="button" @click="navigate('/')">{{ t.nav.home }}</button>
                        <span>/</span>
                        <span>{{ t.nav.book }}</span>
                    </div>
                    <h1 class="section-title editorial-title">{{ t.booking.title }}</h1>
                    <p class="section-subtitle" style="max-width:680px;">{{ t.booking.sub }}</p>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <SmartBookingSection :lang="lang" :t="t" :branches="data.branches" :services="data.services" :doctors="data.doctors" :preselect="bookingPreselect" />
                </div>
            </section>
        </main>

        <!-- =================================================================
             PAGE 7: BRANCHES & CONTACT (/branches)
             ================================================================= -->
        <main v-else-if="currentPath === '/branches'">
            <section class="page-hero">
                <div class="container">
                    <div class="page-breadcrumb">
                        <button type="button" @click="navigate('/')">{{ t.nav.home }}</button>
                        <span>/</span>
                        <span>{{ t.nav.branches }}</span>
                    </div>
                    <h1 class="section-title editorial-title">{{ t.branches.title }}</h1>
                    <p class="section-subtitle" style="max-width:680px;">{{ t.branches.sub }}</p>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="grid-3">
                        <article v-for="b in data.branches" :key="b.id" class="card">
                            <span class="eyebrow" style="margin-bottom:0.75rem;">📍 {{ lang === 'ar' ? b.name_ar : b.name_en }}</span>
                            <h3 style="font-size:1.12rem; color:var(--teal-900); margin-bottom:0.5rem;">{{ lang === 'ar' ? b.address_ar : b.address_en }}</h3>
                            <p style="font-size:0.86rem; color:var(--ink-500); margin-bottom:0.65rem;">🕒 {{ lang === 'ar' ? b.working_hours_ar : b.working_hours_en }}</p>
                            <p style="font-size:1rem; font-weight:800; color:var(--gold-600); margin-bottom:1.25rem;" dir="ltr">{{ b.phone }}</p>
                            <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                                <a :href="`tel:${b.phone}`" class="btn btn--primary btn--sm" style="flex:1;">{{ t.branches.call }}</a>
                                <a :href="`https://wa.me/${b.whatsapp}`" target="_blank" rel="noopener" class="btn btn--whatsapp btn--sm" style="flex:1;">{{ t.branches.whatsapp }}</a>
                                <a v-if="b.map_url" :href="b.map_url" target="_blank" rel="noopener" class="btn btn--outline btn--sm" style="width:100%;">{{ t.branches.directions }} ↗</a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>
        </main>

        <!-- DEDICATED SERVICE / BRANCH LANDING PAGES (/services/:slug, /branches/:slug) -->
        <LandingDetailView
            v-else-if="activeServiceSlug || activeBranchSlug"
            :lang="lang"
            :t="t"
            :service="matchedService"
            :branch="matchedBranch"
            :services="data.services"
            @navigate="navigate"
            @book="jumpToBooking"
        />

        <!-- E-E-A-T MEDICAL GUIDES HUB & ARTICLES (/guides, /guides/:slug) -->
        <MedicalGuidesView
            v-else-if="currentPath === '/guides' || activeGuideSlug"
            :lang="lang"
            :t="t"
            :slug="activeGuideSlug"
            @navigate="navigate"
            @book="jumpToBooking()"
        />

        <!-- Footer -->
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.85rem; margin-bottom:0.85rem;">
                            <img src="/images/official/logo-luxury.jpg" alt="عيادات الحياة لطب الأسنان" class="brand-logo-img" />
                            <strong style="font-size:1.25rem; color:#fff;">{{ t.brandName }}</strong>
                        </div>
                        <p style="font-size:0.9rem; color:rgba(255,255,255,0.72); max-width:360px;">{{ t.footer.about }}</p>
                    </div>
                    <div>
                        <strong style="color:var(--gold-400); display:block; margin-bottom:0.85rem;">{{ t.footer.linksTitle }}</strong>
                        <ul style="list-style:none; display:flex; flex-direction:column; gap:0.55rem; font-size:0.9rem;">
                            <li><a href="/" @click.prevent="navigate('/')">{{ t.nav.home }}</a></li>
                            <li><a href="/doctors" @click.prevent="navigate('/doctors')">{{ t.nav.doctors }}</a></li>
                            <li><a href="/services" @click.prevent="navigate('/services')">{{ t.nav.services }}</a></li>
                            <li><a href="/cases" @click.prevent="navigate('/cases')">{{ t.nav.cases }}</a></li>
                            <li><a href="/tourism" @click.prevent="navigate('/tourism')">{{ lang === 'ar' ? 'السياحة العلاجية' : 'Global Dental Tourism' }}</a></li>
                            <li><a href="/guides" @click.prevent="navigate('/guides')">{{ lang === 'ar' ? 'الدليل الطبي الموثّق' : 'Medical Guides' }}</a></li>
                            <li><a href="/booking" @click.prevent="navigate('/booking')">{{ t.nav.book }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <strong style="color:var(--gold-400); display:block; margin-bottom:0.85rem;">{{ t.footer.branchesTitle }}</strong>
                        <ul style="list-style:none; display:flex; flex-direction:column; gap:0.7rem; font-size:0.88rem;">
                            <li v-for="b in data.branches" :key="b.id">
                                <strong style="color:#fff;">{{ lang === 'ar' ? b.name_ar : b.name_en }}:</strong>
                                {{ lang === 'ar' ? b.address_ar : b.address_en }} —
                                <a :href="`tel:${b.phone}`" style="color:var(--gold-400);" dir="ltr">{{ b.phone }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span>{{ t.footer.rights }}</span>
                    <span>Al-Hayat Dental Clinics • Cairo</span>
                </div>
            </div>
        </footer>

        <!-- Floating Multi-Branch WhatsApp Concierge -->
        <div class="whatsapp-fab">
            <div v-if="waOpen" class="whatsapp-popover">
                <div class="whatsapp-popover-head">
                    <strong style="display:block; font-size:0.95rem;">{{ t.whatsappFab.title }}</strong>
                    <span style="font-size:0.78rem; opacity:0.8;">{{ t.whatsappFab.sub }}</span>
                </div>
                <a v-for="b in data.branches" :key="b.id" :href="`https://wa.me/${b.whatsapp}`" target="_blank" rel="noopener" class="whatsapp-branch-link">
                    <span>{{ lang === 'ar' ? b.name_ar : b.name_en }}</span>
                    <span style="color:#1FA855;" dir="ltr">{{ b.phone }} ↗</span>
                </a>
            </div>
            <button type="button" class="whatsapp-trigger" @click="waOpen = !waOpen">
                <span>💬</span>
                <span>{{ t.whatsappFab.label }}</span>
            </button>
        </div>

        <!-- Service Details Modal -->
        <ServiceDetailModal :service="activeService" :lang="lang" :t="t" @close="activeService = null" @book="bookFromModal" />
    </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted, reactive, ref, watch } from 'vue';
import { api } from './api';
import { translations } from './i18n';
import AdminDashboard from './components/AdminDashboard.vue';
import BeforeAfterSlider from './components/BeforeAfterSlider.vue';
import BentoExperienceGrid from './components/BentoExperienceGrid.vue';
import CostInstallmentCalculator from './components/CostInstallmentCalculator.vue';
import GlobalTourismHub from './components/GlobalTourismHub.vue';
import LandingDetailView from './components/LandingDetailView.vue';
import MedicalGuidesView from './components/MedicalGuidesView.vue';
import MobileAppShell from './components/MobileAppShell.vue';
import ReviewsMarquee from './components/ReviewsMarquee.vue';
import ServiceDetailModal from './components/ServiceDetailModal.vue';
import SmartBookingSection from './components/SmartBookingSection.vue';
import SmileAdvisorQuiz from './components/SmileAdvisorQuiz.vue';

const VALID_PATHS = ['/', '/services', '/doctors', '/cases', '/tourism', '/booking', '/branches', '/guides', '/faq', '/admin'];

function normalizePath(raw) {
    let p = (raw || '/').replace(/\/+$/, '') || '/';
    if (p === '/en' || p.startsWith('/en/')) p = p.slice(3) || '/';
    if (p === '/ar' || p.startsWith('/ar/')) p = p.slice(3) || '/';
    if (p === '/dental-tourism') return '/tourism';
    if (/^\/(services|branches|guides)\/[a-z0-9-]+$/i.test(p)) return p;
    return VALID_PATHS.includes(p) ? p : '/';
}

const lang = ref(window.location.pathname.startsWith('/en') ? 'en' : 'ar');
const currentPath = ref(normalizePath(window.location.pathname));
const isMobile = ref(window.matchMedia('(max-width: 768px)').matches);
const scrolled = ref(false);
const mobileOpen = ref(false);
const waOpen = ref(false);
const activeService = ref(null);
const activeCaseFilter = ref('all');
const bookingPreselect = ref({});

const data = reactive({
    clinic: { google_rating: 4.8, years_experience: 15, happy_smiles: 12400 },
    branches: [],
    doctors: [],
    services: [],
    packages: [],
    cases: [],
    reviews: [],
});

const t = computed(() => translations[lang.value]);
const caseCategories = ['all', 'hollywood', 'veneers', 'implants'];

const FAQ_DATA = {
    ar: [
        {
            q: 'ما هي فروع عيادات الحياة لطب الأسنان ومواعيد العمل؟',
            a: 'تمتلك عيادات الحياة لطب الأسنان ٣ فروع رئيسية في القاهرة والجيزة: فرع الشيخ زايد (تريفيوم مول، المحور المركزي — 01275369963)، وفرع 6 أكتوبر (سيلا مول — 01003388715)، وفرع المهندسين (٢٩ شارع شهاب — 01112250005). مواعيد العمل من السبت إلى الخميس من ١٢ ظهراً (١ ظهراً بالمهندسين) حتى ١٠ مساءً.',
        },
        {
            q: 'كم تستغرق ابتسامة هوليوود الرقمية في عيادات الحياة؟',
            a: 'تستغرق ابتسامة هوليوود الرقمية من ٥ إلى ٧ أيام فقط خلال ٢ إلى ٣ زيارات، وتشمل المسح الرقمي ثلاثي الأبعاد (3D Intraoral Scan)، وتجربة البروفة الحية (Mock-up) قبل أي تحضير، ثم تثبيت عدسات E-Max السويسرية الأصلية.',
        },
        {
            q: 'هل الفينيرز أو ابتسامة هوليوود تضر الأسنان الطبيعية؟',
            a: 'لا؛ في عيادات الحياة نعتمد التحضير التحفظي المجهري تحت التكبير للحفاظ على طبقة مينا الأسنان الطبيعية، مع استخدام عدسات E-Max السويسرية فائقة الرقة والمقاومة للتصبغات لمدة ١٠ إلى ١٥ عاماً وأكثر.',
        },
        {
            q: 'هل زراعة الأسنان الموجهة ثلاثية الأبعاد (CBCT) مؤلمة؟',
            a: 'تتم زراعة الأسنان الموجهة بالأشعة ثلاثية الأبعاد CBCT تحت تخدير موضعي حديث بدون شق جراحي كبير وبلا ألم، وتستغرق الزرعة الواحدة ٣٠ إلى ٤٥ دقيقة فقط باستخدام زراعات سويسرية وألمانية معتمدة.',
        },
        {
            q: 'ما الفرق بين عدسات الفينيرز (E-Max) وتيجان الزيركون؟',
            a: 'عدسات E-Max قشور خزفية فائقة الرقة تُستخدم لتجميل الأسنان الأمامية وإغلاق الفراغات وتوحيد اللون بشفافية طبيعية، بينما تيجان الزيركون متعددة الطبقات توفر متانة عالية لتعويض الأسنان المتضررة أو فوق الزراعات بدون معدن.',
        },
        {
            q: 'هل توفر عيادات الحياة خدمات السياحة العلاجية لضيوف الخليج وأوروبا؟',
            a: 'نعم، نوفر برامج سياحة علاجية متكاملة في القاهرة خلال ٥ إلى ٧ أيام تشمل تخطيطاً مسبقاً قبل السفر، أولوية مواعيد متتالية، تنسيق الإقامة، ومتابعة مستمرة بعد العودة لضيوفنا من السعودية والإمارات والكويت وقطر وأوروبا.',
        },
        {
            q: 'كم يستغرق تبييض الأسنان بالليزر وهل يسبب حساسية؟',
            a: 'تستغرق جلسة تبييض الأسنان بالليزر البارد ٤٥ دقيقة فقط في زيارة واحدة وتمنح تفتيحاً آمناً حتى ٨ درجات مع طبقة حماية كاملة للثة وجل فلورايد مهدئ يمنع الحساسية.',
        },
        {
            q: 'كيف أحجز موعداً في عيادات الحياة لطب الأسنان؟',
            a: 'يمكنك الحجز الفوري عبر نموذج الحجز الإلكتروني على الموقع باختيار الفرع والخدمة والطبيب والميعاد المتاح، أو التواصل مباشرة عبر واتساب أو الهاتف مع فرع الشيخ زايد (01275369963) أو 6 أكتوبر (01003388715) أو المهندسين (01112250005).',
        },
    ],
    en: [
        {
            q: 'Where are Al-Hayat Dental Clinics located in Egypt and what are the working hours?',
            a: 'Al-Hayat Dental Clinics operates 3 luxury branches in Greater Cairo & Giza: Sheikh Zayed (Trivium Mall, Central Axis — +201275369963), 6th of October City (Sila Mall — +201003388715), and Mohandessin (29 Shehab Street — +201112250005). Open Saturday to Thursday from 12:00 PM (1:00 PM in Mohandessin) to 10:00 PM.',
        },
        {
            q: 'How long does a Digital Hollywood Smile take at Al-Hayat Dental Clinics?',
            a: 'A Digital Hollywood Smile is completed in 5 to 7 days across 2 to 3 visits, including 3D intraoral scanning, a live smile Mock-up preview before any tooth preparation, and final bonding of authentic Swiss E-Max veneers.',
        },
        {
            q: 'Do porcelain E-Max veneers damage natural teeth?',
            a: 'No. Our AACD-accredited specialists follow conservative, magnified minimally invasive preparation protocols to preserve healthy tooth enamel while delivering stain-resistant Swiss E-Max veneers designed to last 10–15+ years.',
        },
        {
            q: 'Are 3D CBCT-guided dental implants painful?',
            a: 'No. 3D CBCT-guided dental implant placement is performed comfortably under modern local anesthesia in 30–45 minutes per implant, avoiding large incisions and ensuring rapid recovery with Swiss and German titanium implants.',
        },
        {
            q: 'What is the difference between E-Max veneers and Zirconia crowns?',
            a: 'E-Max porcelain veneers are ultra-thin cosmetic shells ideal for front teeth aesthetics, gaps, and shade enhancement with lifelike translucency, whereas multi-layered metal-free Zirconia crowns provide superior strength for heavily restored teeth, bridges, and dental implants.',
        },
        {
            q: 'Do you offer Dental Tourism packages in Cairo for international patients?',
            a: 'Yes. Al-Hayat Dental Clinics offers dedicated 5–7 day dental tourism itineraries in Cairo for guests from Saudi Arabia, UAE, Kuwait, UK, and Europe, including remote pre-arrival planning, priority clinical scheduling, and post-treatment follow-up.',
        },
        {
            q: 'How long does laser teeth whitening take and is it safe for sensitive teeth?',
            a: 'Cold-light laser teeth whitening takes 45 minutes in a single visit and brightens teeth up to 8 shades safely, using a protective gingival barrier and soothing mineral desensitizers.',
        },
        {
            q: 'How can I book an appointment at Al-Hayat Dental Clinics?',
            a: 'You can book instantly online by selecting your preferred branch, treatment, specialist, and live time slot, or contact us directly via WhatsApp or phone for Sheikh Zayed (+201275369963), 6th of October (+201003388715), or Mohandessin (+201112250005).',
        },
    ],
};

const activeServiceSlug = computed(() => {
    const m = currentPath.value.match(/^\/services\/([a-z0-9-]+)$/i);
    return m ? m[1] : '';
});
const activeBranchSlug = computed(() => {
    const m = currentPath.value.match(/^\/branches\/([a-z0-9-]+)$/i);
    return m ? m[1] : '';
});
const activeGuideSlug = computed(() => {
    const m = currentPath.value.match(/^\/guides\/([a-z0-9-]+)$/i);
    return m ? m[1] : '';
});
const matchedService = computed(() => (activeServiceSlug.value ? data.services.find((s) => s.slug === activeServiceSlug.value) || null : null));
const matchedBranch = computed(() => (activeBranchSlug.value ? data.branches.find((b) => b.slug === activeBranchSlug.value) || null : null));

const faqItems = computed(() => FAQ_DATA[lang.value] || FAQ_DATA.ar);

const ROUTE_TITLES = {
    '/': {
        ar: 'عيادات الحياة لطب الأسنان | أفضل عيادة أسنان في الشيخ زايد و6 أكتوبر والمهندسين',
        en: 'Al-Hayat Dental Clinics Egypt | Luxury Hollywood Smile, Veneers & Implants in Cairo',
    },
    '/services': {
        ar: 'خدمات تجميل وزراعة الأسنان | ابتسامة هوليوود، فينيرز E-Max، زراعة 3D — عيادات الحياة',
        en: 'Cosmetic & Implant Dental Services | Al-Hayat Dental Clinics Egypt',
    },
    '/doctors': {
        ar: 'فريق أطباء واستشاريي عيادات الحياة لطب الأسنان (أعضاء AACD & ESDI)',
        en: 'Senior Dental Specialists & Consultants (AACD & ESDI) | Al-Hayat Dental Clinics',
    },
    '/cases': {
        ar: 'معرض نتائج قبل وبعد (حالات حقيقية بدون فلاتر) | عيادات الحياة لطب الأسنان',
        en: 'Real Before & After Dental Transformations | Al-Hayat Dental Clinics Egypt',
    },
    '/tourism': {
        ar: 'السياحة العلاجية لطب الأسنان في مصر | عيادات الحياة — القاهرة والشيخ زايد',
        en: 'Luxury Dental Tourism in Cairo, Egypt | Al-Hayat Dental Clinics',
    },
    '/booking': {
        ar: 'احجز موعدك الآن أونلاين | عيادات الحياة لطب الأسنان',
        en: 'Book Your Dental Appointment Online | Al-Hayat Dental Clinics Cairo',
    },
    '/branches': {
        ar: 'فروع عيادات الحياة لطب الأسنان | الشيخ زايد، 6 أكتوبر، المهندسين',
        en: 'Al-Hayat Dental Clinics Branches | Sheikh Zayed, 6th of October & Mohandessin',
    },
};

const DOCTOR_QUOTES = {
    1: {
        author: 'Rakia Ibrahim',
        ar: 'دكتور وسام الدين ممتاز وبيشرح الحالة بالتفاصيل والصور وبيدي المريض وقته الكامل.',
        en: 'Dr. Wessam explains every detail with visuals and gives each patient unhurried attention.',
    },
    2: {
        author: 'Khaled • KSA',
        ar: 'سافرت من السعودية خصيصاً لعمل الابتسامة — يد د. غسان واحترافيته لا تُضاهى.',
        en: 'Traveled from Saudi Arabia specifically for Dr. Ghassan’s unmatched skill and professionalism.',
    },
    3: {
        author: 'Elghazi Boushra',
        ar: 'شغلهم الرائع وتبسيطهم للأشياء يخلي الواحد في قمة السعادة — أحسن عيادة في مصر.',
        en: 'Exceptional artistry and effortless reassurance — truly the finest clinic in Egypt.',
    },
};

function doctorQuote(id) {
    return DOCTOR_QUOTES[id] || null;
}

const filteredCases = computed(() => {
    if (activeCaseFilter.value === 'all') return data.cases;
    return data.cases.filter((c) => c.category === activeCaseFilter.value);
});

watch(
    [lang, currentPath],
    ([val, path]) => {
        document.documentElement.lang = val === 'ar' ? 'ar-EG' : 'en';
        document.documentElement.dir = val === 'ar' ? 'rtl' : 'ltr';
        const titles = ROUTE_TITLES[path] || ROUTE_TITLES['/'];
        if (path !== '/admin') {
            document.title = titles[val] || titles.ar;
        }
    },
    { immediate: true }
);

function navigate(path) {
    const clean = normalizePath(path);
    currentPath.value = clean;
    mobileOpen.value = false;
    const browserPath = lang.value === 'en' && clean !== '/admin'
        ? (clean === '/' ? '/en' : '/en' + clean)
        : clean;
    if (window.location.pathname !== browserPath) {
        window.history.pushState({}, '', browserPath);
        if (typeof window.gtag === 'function') {
            window.gtag('event', 'page_view', {
                page_path: browserPath,
                page_title: document.title,
            });
        }
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function trackConversion(eventName, params = {}) {
    if (typeof window.gtag === 'function') {
        window.gtag('event', eventName, params);
    }
}

function toggleLang() {
    lang.value = lang.value === 'ar' ? 'en' : 'ar';
    if (currentPath.value !== '/admin') {
        const browserPath = lang.value === 'en'
            ? (currentPath.value === '/' ? '/en' : '/en' + currentPath.value)
            : currentPath.value;
        window.history.replaceState({}, '', browserPath);
    }
}

function jumpToBooking(preselect = {}) {
    bookingPreselect.value = { ...preselect };
    navigate('/booking');
}

function bookFromModal(svc) {
    activeService.value = null;
    jumpToBooking({ serviceId: svc.id });
}

function handleQuizRecommendation(slug) {
    const svc = data.services.find((s) => s.slug === slug);
    jumpToBooking({ serviceId: svc?.id || 1 });
}

function onScroll() {
    scrolled.value = window.scrollY > 18;
}

function onPopState() {
    currentPath.value = normalizePath(window.location.pathname);
    window.scrollTo({ top: 0, behavior: 'auto' });
}

let mobileMq;
function handleMediaChange(e) {
    isMobile.value = e.matches;
}

onMounted(async () => {
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('popstate', onPopState);
    mobileMq = window.matchMedia('(max-width: 768px)');
    isMobile.value = mobileMq.matches;
    mobileMq.addEventListener('change', handleMediaChange);
    const res = await api.bootstrap();
    Object.assign(data, res);
});

onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('popstate', onPopState);
    if (mobileMq) mobileMq.removeEventListener('change', handleMediaChange);
});
</script>
