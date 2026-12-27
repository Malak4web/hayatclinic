<template>
    <AdminDashboard v-if="isAdminRoute" :lang="lang" @exit-admin="closeAdmin" />

    <MobileAppShell
        v-else-if="isMobile"
        :lang="lang"
        :t="t"
        :data="data"
        @toggle-lang="toggleLang"
    />

    <div v-else>
        <!-- Glassmorphic Sticky Header with Official Logo & Live Currency Switcher -->
        <header class="site-header" :class="{ 'is-scrolled': scrolled }">
            <div class="container header-inner">
                <a href="#top" class="brand">
                    <img
                        src="/images/brand/hayat-monogram.jpg"
                        alt="HAYAT Dental Maison Monogram"
                        class="brand-logo-img"
                    />
                    <div class="brand-text">
                        <span class="brand-name">{{ t.brandName }}</span>
                        <span class="brand-sub">{{ t.brandSub }}</span>
                    </div>
                </a>

                <nav aria-label="Primary">
                    <ul class="nav-links">
                        <li><a href="#services" class="nav-link">{{ t.nav.services }}</a></li>
                        <li><a href="#cases" class="nav-link">{{ t.nav.cases }}</a></li>
                        <li><a href="#calculator" class="nav-link">{{ lang === 'ar' ? 'خطتك العلاجية' : 'Plan Builder' }}</a></li>
                        <li><a href="#global-tourism" class="nav-link">{{ lang === 'ar' ? 'السياحة العلاجية' : 'Global Patients' }}</a></li>
                        <li><a href="#doctors" class="nav-link">{{ t.nav.doctors }}</a></li>
                        <li><a href="#branches" class="nav-link">{{ t.nav.branches }}</a></li>
                    </ul>
                </nav>

                <div class="header-actions">
                    <button type="button" class="lang-toggle" @click="toggleLang">
                        {{ lang === 'ar' ? 'EN' : 'عربي' }}
                    </button>
                    <a href="#booking" class="btn btn--primary btn--sm">{{ t.nav.book }}</a>
                    <button type="button" class="mobile-menu-btn" @click="mobileOpen = !mobileOpen" aria-label="Menu">
                        ☰
                    </button>
                </div>
            </div>
        </header>

        <!-- Mobile Drawer -->
        <div v-if="mobileOpen" class="mobile-drawer" @click="mobileOpen = false">
            <a href="#services" class="nav-link">{{ t.nav.services }}</a>
            <a href="#cases" class="nav-link">{{ t.nav.cases }}</a>
            <a href="#calculator" class="nav-link">{{ lang === 'ar' ? 'حاسبة التكلفة' : 'Cost Estimator' }}</a>
            <a href="#global-tourism" class="nav-link">{{ lang === 'ar' ? 'السياحة العلاجية' : 'Global Patients' }}</a>
            <a href="#doctors" class="nav-link">{{ t.nav.doctors }}</a>
            <a href="#branches" class="nav-link">{{ t.nav.branches }}</a>
            <a href="#booking" class="btn btn--primary">{{ t.nav.book }}</a>
        </div>

        <!-- Hero Section (Real Enhanced Hayat Reception + Official Gold Emblem) -->
        <section id="top" class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow">✦ {{ t.hero.badge }}</span>
                    <h1 class="hero-title editorial-title">
                        {{ t.hero.titleStart }}
                        <span class="accent">{{ t.hero.titleAccent }}</span>
                    </h1>
                    <p class="hero-desc">{{ t.hero.desc }}</p>

                    <div class="hero-ctas">
                        <a href="#booking" class="btn btn--primary">{{ t.hero.ctaBook }}</a>
                        <a href="#calculator" class="btn btn--gold">{{ lang === 'ar' ? 'صمّم خطتك العلاجية' : 'Build Your Plan' }}</a>
                        <a href="#global-tourism" class="btn btn--outline">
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
                        <img
                            src="/images/brand/reception-atelier.jpg"
                            alt="عيادات الحياة لطب الأسنان"
                        />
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

        <!-- Google Reviews — Elevated FIRST Section (Dual Opposing Luxury Marquee + Direct Conversion CTA) -->
        <section id="reviews" class="section section--alt" style="overflow:hidden;">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="eyebrow">★★★★★ {{ t.reviews.eyebrow }}</span>
                    <h2 class="section-title editorial-title">{{ t.reviews.title }}</h2>
                    <p class="section-subtitle">{{ t.reviews.sub }}</p>
                </div>
            </div>
            <ReviewsMarquee :reviews="data.reviews" :lang="lang" />
            <div class="container" style="text-align:center; margin-top:2.2rem;">
                <a href="#booking" class="btn btn--primary">
                    {{ lang === 'ar' ? 'ابدأ تجربتك الآن — احجز موعدك' : 'Begin Your Experience — Book Now' }}
                </a>
            </div>
        </section>

        <!-- Bento Luxury Experience Grid -->
        <section class="section">
            <div class="container">
                <BentoExperienceGrid :lang="lang" />
            </div>
        </section>

        <!-- Doctors Showcase (Elevated High for Immediate Clinical Trust) -->
        <section id="doctors" class="section section--alt">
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
                            <p style="font-size:0.88rem; color:var(--ink-500); margin-bottom:0.9rem; flex:1;">{{ lang === 'ar' ? doc.bio_ar : doc.bio_en }}</p>
                            <div
                                v-if="doctorQuote(doc.id)"
                                style="padding:0.75rem 0.9rem; border-radius:12px; background:var(--bg-ivory); border-inline-start:3px solid var(--gold-500); margin-bottom:1rem; font-size:0.8rem; color:var(--ink-700);"
                            >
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
            </div>
        </section>

        <!-- New HAYAT Brand Identity Showcase -->
        <section id="brand-maison" class="section section--alt">
            <div class="container">
                <BrandMaisonShowcase :lang="lang" />
            </div>
        </section>

        <!-- Services Grid (With Live Multi-Currency Pricing) -->
        <section id="services" class="section">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="eyebrow">{{ t.services.eyebrow }}</span>
                    <h2 class="section-title editorial-title">{{ t.services.title }}</h2>
                    <p class="section-subtitle">{{ t.services.sub }}</p>
                </div>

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
                                <span style="color:var(--gold-600);">
                                    ✦ {{ lang === 'ar' ? 'خطة مخصصة بعد التقييم' : 'Tailored After Exam' }}
                                </span>
                            </div>
                            <div class="service-actions">
                                <button type="button" class="btn btn--outline btn--sm" style="flex:1;" @click="activeService = svc">
                                    {{ t.services.details }}
                                </button>
                                <button type="button" class="btn btn--primary btn--sm" style="flex:1;" @click="jumpToBooking({ serviceId: svc.id })">
                                    {{ t.services.bookThis }}
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Bespoke Treatment Plan Builder (Zero Prices) -->
        <section id="calculator" class="section section--alt">
            <div class="container">
                <CostInstallmentCalculator
                    :lang="lang"
                    :branches="data.branches"
                    @book-quote="jumpToBooking"
                />
            </div>
        </section>

        <!-- Sculptural Curved Transition into Dark Band -->
        <svg class="curve-divider" viewBox="0 0 1440 54" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,54 L0,22 Q720,-24 1440,22 L1440,54 Z" fill="#141210" />
        </svg>

        <!-- Global Dental Tourism Hub (International Growth Engine) -->
        <section id="global-tourism" class="section section--dark">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="eyebrow eyebrow--dark">✈️ {{ lang === 'ar' ? 'وجهة عالمية لطب الأسنان في القاهرة' : 'International Dental Destination — West Cairo' }}</span>
                    <h2 class="section-title editorial-title">
                        {{ lang === 'ar' ? 'ابتسامة بمواصفات سويسرية.. في قلب القاهرة' : 'Swiss-Grade Dentistry in the Heart of West Cairo' }}
                    </h2>
                    <p class="section-subtitle">
                        {{ lang === 'ar' ? 'نستقبل مرضانا من الخليج وأوروبا وأمريكا بخطة علاجية مضمونة في ٥ أيام فقط وبوفر يصل إلى ٧٤٪.' : 'Welcoming international patients from the Gulf, Europe, and North America with a precision 5-day VIP smile protocol.' }}
                    </p>
                </div>
                <GlobalTourismHub :lang="lang" :branches="data.branches" />
            </div>
        </section>

        <!-- Real Clinical Before & After Gallery (Zero Women Images) -->
        <section id="cases" class="section">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="eyebrow">{{ t.cases.eyebrow }}</span>
                    <h2 class="section-title editorial-title">{{ t.cases.title }}</h2>
                    <p class="section-subtitle">{{ t.cases.sub }}</p>
                </div>

                <div class="filter-tabs">
                    <button
                        v-for="cat in caseCategories"
                        :key="cat"
                        type="button"
                        class="filter-tab"
                        :class="{ 'is-active': activeCaseFilter === cat }"
                        @click="activeCaseFilter = cat"
                    >
                        {{ t.cases.filters[cat] }}
                    </button>
                </div>

                <div class="grid-3">
                    <article v-for="c in filteredCases" :key="c.id" class="card ba-card">
                        <BeforeAfterSlider
                            :before-image="c.before_image_url"
                            :after-image="c.after_image_url"
                            :before-label="t.cases.before"
                            :after-label="t.cases.after"
                        />
                        <div class="ba-info">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                                <strong style="font-size:1.05rem; color:var(--teal-900);">{{ lang === 'ar' ? c.title_ar : c.title_en }}</strong>
                            </div>
                            <p style="font-size:0.88rem; color:var(--ink-500); margin-bottom:1rem;">{{ lang === 'ar' ? c.summary_ar : c.summary_en }}</p>
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
                                <span v-if="c.doctor" style="font-size:0.82rem; font-weight:700; color:var(--teal-800);">
                                    {{ lang === 'ar' ? c.doctor.name_ar : c.doctor.name_en }}
                                </span>
                                <button type="button" class="btn btn--outline btn--sm" @click="jumpToBooking({ notes: lang === 'ar' ? c.title_ar : c.title_en })">
                                    {{ t.cases.bookSimilar }}
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Real Clinic Luxury Suite Editorial Showcase -->
        <section class="section section--alt" style="padding-block:3.5rem;">
            <div class="container">
                <div class="clinic-showcase-banner">
                    <img
                        src="/images/brand/suite-atelier.jpg"
                        alt="جناح العلاج — عيادات الحياة لطب الأسنان"
                    />
                    <div class="clinic-showcase-overlay">
                        <span class="eyebrow eyebrow--dark">✦ {{ lang === 'ar' ? 'جولة داخل عيادات الحياة' : 'Inside Al-Hayat Dental Clinics' }}</span>
                        <h2 style="font-size:clamp(1.65rem, 3vw, 2.5rem); font-weight:800; margin-bottom:0.65rem;">
                            {{ lang === 'ar' ? 'مكان مصمم ليمنحك الهدوء والثقة التامة' : 'An Architectural Space Designed for Calm & Confidence' }}
                        </h2>
                        <p style="max-width:640px; color:rgba(255,255,255,0.86); margin-bottom:1.25rem;">
                            {{ lang === 'ar' ? 'غرف علاج معقمة بأحدث التقنيات الأوروبية وإضاءة هادئة وتجهيزات رقمية متكاملة لأن زيارة طبيب الأسنان يجب أن تكون تجربة راقية ومريحة.' : 'European Class-B sterilized suites with serene daylight and digital precision — because dental care should feel calm and restorative.' }}
                        </p>
                        <a href="#booking" class="btn btn--gold btn--sm">{{ t.hero.ctaBook }}</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Interactive Smile Advisor Quiz -->
        <section id="smile-quiz" class="section">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="eyebrow">{{ t.quiz.eyebrow }}</span>
                    <h2 class="section-title editorial-title">{{ t.quiz.title }}</h2>
                    <p class="section-subtitle">{{ t.quiz.sub }}</p>
                </div>
                <SmileAdvisorQuiz :lang="lang" :t="t" @book-recommended="handleQuizRecommendation" />
            </div>
        </section>

        <!-- Transparent Treatment Packages -->
        <section id="packages" class="section">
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
                        <button
                            type="button"
                            class="btn"
                            :class="pkg.is_popular ? 'btn--gold' : 'btn--primary'"
                            style="width:100%;"
                            @click="jumpToBooking({ notes: lang === 'ar' ? pkg.name_ar : pkg.name_en })"
                        >
                            {{ t.packages.choose }}
                        </button>
                    </article>
                </div>
            </div>
        </section>

        <!-- Smart Multi-Branch Appointment Booking -->
        <section id="booking" class="section section--alt">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="eyebrow">{{ t.booking.eyebrow }}</span>
                    <h2 class="section-title editorial-title">{{ t.booking.title }}</h2>
                    <p class="section-subtitle">{{ t.booking.sub }}</p>
                </div>
                <SmartBookingSection
                    :lang="lang"
                    :t="t"
                    :branches="data.branches"
                    :services="data.services"
                    :doctors="data.doctors"
                    :preselect="bookingPreselect"
                />
            </div>
        </section>

        <!-- 3 Branches Hub -->
        <section id="branches" class="section">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="eyebrow">{{ t.branches.eyebrow }}</span>
                    <h2 class="section-title editorial-title">{{ t.branches.title }}</h2>
                    <p class="section-subtitle">{{ t.branches.sub }}</p>
                </div>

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

        <!-- Footer with Official Logo -->
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.85rem; margin-bottom:0.85rem;">
                            <img src="/images/brand/hayat-monogram.jpg" alt="Al-Hayat Logo" class="brand-logo-img" />
                            <strong style="font-size:1.25rem; color:#fff;">{{ t.brandName }}</strong>
                        </div>
                        <p style="font-size:0.9rem; color:rgba(255,255,255,0.72); max-width:360px; margin-bottom:1.25rem;">{{ t.footer.about }}</p>
                    </div>
                    <div>
                        <strong style="color:var(--gold-400); display:block; margin-bottom:0.85rem;">{{ t.footer.linksTitle }}</strong>
                        <ul style="list-style:none; display:flex; flex-direction:column; gap:0.55rem; font-size:0.9rem;">
                            <li><a href="#services">{{ t.nav.services }}</a></li>
                            <li><a href="#calculator">{{ lang === 'ar' ? 'مُصمّم خطتك العلاجية' : 'Treatment Plan Builder' }}</a></li>
                            <li><a href="#global-tourism">{{ lang === 'ar' ? 'السياحة العلاجية العالمية' : 'Global Dental Tourism' }}</a></li>
                            <li><a href="#cases">{{ t.nav.cases }}</a></li>
                            <li><a href="#booking">{{ t.nav.book }}</a></li>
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
                    <span>Laravel + Vue 3 + MySQL • Global Dental Platform</span>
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
                <a
                    v-for="b in data.branches"
                    :key="b.id"
                    :href="`https://wa.me/${b.whatsapp}`"
                    target="_blank"
                    rel="noopener"
                    class="whatsapp-branch-link"
                >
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
        <ServiceDetailModal
            :service="activeService"
            :lang="lang"
            :t="t"
            @close="activeService = null"
            @book="bookFromModal"
        />
    </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted, reactive, ref, watch } from 'vue';
import { api } from './api';
import { translations } from './i18n';
import AdminDashboard from './components/AdminDashboard.vue';
import BeforeAfterSlider from './components/BeforeAfterSlider.vue';
import BentoExperienceGrid from './components/BentoExperienceGrid.vue';
import BrandMaisonShowcase from './components/BrandMaisonShowcase.vue';
import CostInstallmentCalculator from './components/CostInstallmentCalculator.vue';
import GlobalTourismHub from './components/GlobalTourismHub.vue';
import MobileAppShell from './components/MobileAppShell.vue';
import ReviewsMarquee from './components/ReviewsMarquee.vue';
import ServiceDetailModal from './components/ServiceDetailModal.vue';
import SmartBookingSection from './components/SmartBookingSection.vue';
import SmileAdvisorQuiz from './components/SmileAdvisorQuiz.vue';

const lang = ref(window.location.pathname.startsWith('/en') ? 'en' : 'ar');
const currency = ref('EGP');
const isAdminRoute = ref(window.location.pathname.startsWith('/admin'));
const isMobile = ref(window.matchMedia('(max-width: 768px)').matches);
const scrolled = ref(false);
const mobileOpen = ref(false);
const waOpen = ref(false);
const activeService = ref(null);
const activeCaseFilter = ref('all');
const bookingPreselect = ref({});

const CURRENCY_RATES = {
    EGP: { rate: 1, symbol: 'ج.م', enSymbol: 'EGP' },
    SAR: { rate: 0.075, symbol: 'ر.س', enSymbol: 'SAR' },
    AED: { rate: 0.073, symbol: 'د.إ', enSymbol: 'AED' },
    USD: { rate: 0.02, symbol: '$', enSymbol: '$' },
    EUR: { rate: 0.0185, symbol: '€', enSymbol: '€' },
};

function formatMoney(egpAmount) {
    const cfg = CURRENCY_RATES[currency.value] || CURRENCY_RATES.EGP;
    const converted = Math.round(egpAmount * cfg.rate);
    const formatted = converted.toLocaleString();
    if (currency.value === 'USD' || currency.value === 'EUR') {
        return `${cfg.symbol}${formatted}`;
    }
    return `${formatted} ${lang.value === 'ar' ? cfg.symbol : cfg.enSymbol}`;
}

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
    lang,
    (val) => {
        document.documentElement.lang = val;
        document.documentElement.dir = val === 'ar' ? 'rtl' : 'ltr';
    },
    { immediate: true }
);

function toggleLang() {
    lang.value = lang.value === 'ar' ? 'en' : 'ar';
}

function openAdmin() {
    isAdminRoute.value = true;
    window.history.pushState({}, '', '/admin');
}

function closeAdmin() {
    isAdminRoute.value = false;
    window.history.pushState({}, '', lang.value === 'en' ? '/en' : '/ar');
}

function jumpToBooking(preselect = {}) {
    bookingPreselect.value = { ...preselect };
    document.getElementById('booking')?.scrollIntoView({ behavior: 'smooth' });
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

let mobileMq;
function handleMediaChange(e) {
    isMobile.value = e.matches;
}

onMounted(async () => {
    window.addEventListener('scroll', onScroll, { passive: true });
    mobileMq = window.matchMedia('(max-width: 768px)');
    isMobile.value = mobileMq.matches;
    mobileMq.addEventListener('change', handleMediaChange);
    const res = await api.bootstrap();
    Object.assign(data, res);
});

onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
    if (mobileMq) mobileMq.removeEventListener('change', handleMediaChange);
});
</script>
