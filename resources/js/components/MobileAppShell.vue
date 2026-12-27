<template>
    <div class="m-app">
        <!-- Native App Top Bar -->
        <header class="m-topbar">
            <div class="m-brand" @click="activeTab = 'home'">
                <img src="/images/official/logo-luxury.jpg" alt="عيادات الحياة" class="m-logo" />
                <div>
                    <span class="m-brand-title">{{ lang === 'ar' ? 'عيادات الحياة' : 'AL-HAYAT CLINICS' }}</span>
                    <button type="button" class="m-branch-pill" @click.stop="switchTab('branches', '/branches')">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z" />
                            <circle cx="12" cy="11" r="2.2" />
                        </svg>
                        <span>{{ activeBranchLabel }}</span>
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="m-top-actions">
                <button type="button" class="m-pill-btn" @click="$emit('toggle-lang')">
                    {{ lang === 'ar' ? 'EN' : 'عربي' }}
                </button>
            </div>
        </header>

        <!-- SCREEN 1: HOME (Luxury App Feed) -->
        <main v-if="activeTab === 'home'" class="m-screen">
            <!-- Flagship App Hero Card -->
            <div class="m-hero-card">
                <img src="/images/brand/reception-atelier.jpg" :alt="lang === 'ar' ? 'عيادات الحياة لطب الأسنان في الشيخ زايد و6 أكتوبر والمهندسين' : 'Al-Hayat Dental Clinics reception in Cairo'" fetchpriority="high" decoding="async" />
                <div class="m-hero-overlay">
                    <span class="m-hero-badge">✦ {{ lang === 'ar' ? 'AACD & ESDI • ٣ فروع متميزة' : 'AACD & ESDI • 3 Premier Suites' }}</span>
                    <h1 class="m-hero-title editorial-title">
                        {{ lang === 'ar' ? 'ابتسامتك الفاخرة تبدأ من هنا.' : 'Your Bespoke Smile Starts Here.' }}
                    </h1>
                    <p class="m-hero-sub">
                        {{ lang === 'ar' ? 'عيادات الحياة لطب الأسنان بخامات سويسرية أصلية وتصميم رقمي قبل البدء.' : 'Al-Hayat Dental Clinics with Swiss E-Max ceramics & 3D digital precision.' }}
                    </p>
                    <div class="m-hero-actions">
                        <button type="button" class="btn btn--gold btn--sm" @click="goBook()">
                            {{ lang === 'ar' ? 'احجز الآن' : 'Book Visit' }}
                        </button>
                        <button type="button" class="btn btn--ghost-light btn--sm" @click="openBookSub('calc')">
                            {{ lang === 'ar' ? 'خطتك العلاجية' : 'Plan Builder' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Live Trust Metrics -->
            <div class="m-metrics">
                <div class="m-metric-box">
                    <strong>4.8 ★</strong>
                    <span>{{ lang === 'ar' ? 'تقييم جوجل' : 'Google Rating' }}</span>
                </div>
                <div class="m-metric-box">
                    <strong>+15</strong>
                    <span>{{ lang === 'ar' ? 'سنة خبرة' : 'Years Exp' }}</span>
                </div>
                <div class="m-metric-box">
                    <strong>+12K</strong>
                    <span>{{ lang === 'ar' ? 'ابتسامة' : 'Smiles' }}</span>
                </div>
            </div>

            <!-- Elevated Top Dual Opposing Reviews Marquee on Mobile Home -->
            <div style="margin-inline:-1rem;">
                <div class="m-sec-head" style="padding-inline:1rem;">
                    <h2 class="m-sec-title">★★★★★ {{ t.reviews.eyebrow }}</h2>
                    <button type="button" class="m-sec-link" @click="goBook()">{{ lang === 'ar' ? 'احجز الآن ←' : 'Book →' }}</button>
                </div>
                <ReviewsMarquee :reviews="data.reviews" :lang="lang" />
            </div>

            <!-- Quick-Action App Stories Rail -->
            <div>
                <div class="m-sec-head">
                    <h2 class="m-sec-title">{{ lang === 'ar' ? 'اختصارات سريعة' : 'Quick Access' }}</h2>
                </div>
                <div class="m-rail">
                    <button type="button" class="m-quick-chip" @click="openBookSub('calc')">
                        <span class="m-quick-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="3" /><path d="M8 7h8M8 12h8M8 16h5" /></svg>
                        </span>
                        <span>{{ lang === 'ar' ? 'خطتك العلاجية' : 'Plan Builder' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="switchTab('tourism', '/tourism')">
                        <span class="m-quick-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M3.6 9h16.8M3.6 15h16.8M12 3a13 13 0 0 1 0 18M12 3a13 13 0 0 0 0 18" /></svg>
                        </span>
                        <span>{{ lang === 'ar' ? 'سياحة علاجية' : 'Global VIP' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="switchTab('cases', '/cases')">
                        <span class="m-quick-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3" /><path d="M12 5v14" /></svg>
                        </span>
                        <span>{{ lang === 'ar' ? 'قبل وبعد' : 'Before/After' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="openBookSub('quiz')">
                        <span class="m-quick-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="m9 12 2 2 4-4" /></svg>
                        </span>
                        <span>{{ lang === 'ar' ? 'مستشار الابتسامة' : 'Smile Quiz' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="switchTab('branches', '/branches')">
                        <span class="m-quick-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z" /><circle cx="12" cy="11" r="2.2" /></svg>
                        </span>
                        <span>{{ lang === 'ar' ? 'فروعنا الـ ٣' : '3 Branches' }}</span>
                    </button>
                </div>
            </div>

            <!-- Horizontal Swipeable Doctors Rail (Elevated High) -->
            <div>
                <div class="m-sec-head">
                    <h2 class="m-sec-title">{{ lang === 'ar' ? 'استشاريو عيادات الحياة' : 'Senior Specialists' }}</h2>
                </div>
                <div class="m-rail">
                    <article v-for="doc in data.doctors" :key="doc.id" class="m-doctor-slide">
                        <img :src="doc.avatar_url || '/images/brand/suite-atelier.jpg'" :alt="lang === 'ar' ? `${doc.name_ar} — عيادات الحياة لطب الأسنان` : `${doc.name_en} — Al-Hayat Dental Clinics`" loading="lazy" decoding="async" />
                        <div style="padding:0.95rem;">
                            <span style="font-size:0.7rem; font-weight:700; color:var(--gold-600); display:block;">{{ doc.credentials }}</span>
                            <strong style="font-size:0.98rem; color:var(--teal-950); display:block;">{{ lang === 'ar' ? doc.name_ar : doc.name_en }}</strong>
                            <span style="font-size:0.76rem; color:var(--ink-500); display:block; margin-bottom:0.75rem;">{{ lang === 'ar' ? doc.title_ar : doc.title_en }}</span>
                            <button type="button" class="btn btn--primary btn--sm" style="width:100%;" @click="goBook({ doctorId: doc.id, branchId: doc.primary_branch_id })">
                                {{ lang === 'ar' ? 'احجز موعد' : 'Book Specialist' }}
                            </button>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Horizontal Swipeable Services Carousel -->
            <div>
                <div class="m-sec-head">
                    <h2 class="m-sec-title">{{ lang === 'ar' ? 'خدمات عيادات الحياة' : 'Signature Treatments' }}</h2>
                    <button type="button" class="m-sec-link" @click="openBookSub('calc')">
                        {{ lang === 'ar' ? 'صمّم خطتك ←' : 'Build Plan →' }}
                    </button>
                </div>
                <div class="m-rail">
                    <article v-for="svc in data.services" :key="svc.id" class="m-service-slide" @click="sheetService = svc">
                        <div class="m-service-slide-img">
                            <img :src="svc.image_url || '/images/brand/suite-atelier.jpg'" :alt="lang === 'ar' ? `${svc.name_ar} — عيادات الحياة` : `${svc.name_en} — Al-Hayat Dental Clinics`" loading="lazy" decoding="async" />
                            <span class="service-pill">{{ lang === 'ar' ? svc.visits_ar : svc.visits_en }}</span>
                        </div>
                        <div style="padding:1rem; display:flex; flex-direction:column; flex:1;">
                            <strong style="font-size:0.98rem; color:var(--teal-950); margin-bottom:0.3rem;">
                                {{ lang === 'ar' ? svc.name_ar : svc.name_en }}
                            </strong>
                            <p style="font-size:0.78rem; color:var(--ink-500); margin-bottom:0.75rem; flex:1;">
                                {{ lang === 'ar' ? svc.short_desc_ar : svc.short_desc_en }}
                            </p>
                            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:0.6rem; border-top:1px solid var(--border-soft);">
                                <span style="font-size:0.74rem; color:var(--gold-600); font-weight:700;">
                                    ⏱ {{ lang === 'ar' ? svc.duration_ar : svc.duration_en }}
                                </span>
                                <span style="font-size:0.76rem; font-weight:800; color:var(--teal-950);">
                                    {{ lang === 'ar' ? 'التفاصيل ←' : 'Details →' }}
                                </span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Brand Identity & Swiss Warranty Passport Card -->
            <div style="background:var(--teal-950); color:#FBF9F4; border-radius:22px; padding:1.25rem; border:1px solid var(--border-gold); display:flex; gap:1rem; align-items:center;">
                <img src="/images/brand/hayat-collateral.jpg" alt="Swiss Warranty Passport" style="width:88px; height:88px; border-radius:14px; object-fit:cover; flex-shrink:0; border:1px solid var(--border-gold);" />
                <div>
                    <span style="font-size:0.7rem; color:var(--gold-400); font-weight:800; display:block; margin-bottom:0.2rem;">
                        🛡️ {{ lang === 'ar' ? 'جواز الضمان السويسري الدولي' : 'SWISS WARRANTY PASSPORT' }}
                    </span>
                    <strong style="font-size:0.95rem; display:block; margin-bottom:0.25rem;">
                        {{ lang === 'ar' ? 'خامات سويسرية وألمانية موثّقة بسيريال عالمي' : 'Authentic Serial-Certified Ceramics & Implants' }}
                    </strong>
                    <span style="font-size:0.76rem; color:rgba(251,249,244,0.72);">
                        {{ lang === 'ar' ? 'مع كل عدسة E-Max أو زرعة تيتانيوم.' : 'Issued with every veneer & implant.' }}
                    </span>
                </div>
            </div>

            <!-- Real Clinic Suite Showcase Card -->
            <div style="border-radius:22px; overflow:hidden; position:relative; min-height:210px; display:flex; align-items:flex-end; border:1px solid var(--border-gold);">
                <img src="/images/brand/suite-atelier.jpg" :alt="lang === 'ar' ? 'جناح علاج معقم في عيادات الحياة لطب الأسنان' : 'Al-Hayat European Class-B Sterilized Dental Suite'" loading="lazy" decoding="async" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;" />
                <div style="position:relative; z-index:2; width:100%; padding:2.2rem 1.15rem 1.15rem; background:linear-gradient(180deg, transparent, rgba(20,18,16,0.9)); color:#fff;">
                    <strong style="display:block; font-size:1.05rem;">{{ lang === 'ar' ? 'أجنحة علاج معقمة بمعايير أوروبية' : 'European Class-B Sterilized Suites' }}</strong>
                    <span style="font-size:0.78rem; color:rgba(255,255,255,0.8);">{{ lang === 'ar' ? 'هدوء معماري وتجربة بدون ألم في فروعنا الثلاثة.' : 'Calm architecture & pain-free precision.' }}</span>
                </div>
            </div>

            <!-- Mobile-First AEO FAQ Section (Matches FAQPage JSON-LD for Google Mobile-First Indexing) -->
            <section aria-labelledby="m-faq-heading" style="margin-top:0.5rem;">
                <div class="m-sec-head">
                    <h2 id="m-faq-heading" class="m-sec-title">✦ {{ lang === 'ar' ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}</h2>
                    <a :href="lang === 'en' ? '/en/guides' : '/guides'" class="m-sec-link">{{ lang === 'ar' ? 'الدليل الطبي ←' : 'Guides →' }}</a>
                </div>
                <div style="display:flex; flex-direction:column; gap:0.65rem;">
                    <details
                        v-for="(item, idx) in mobileFaqs"
                        :key="idx"
                        class="card"
                        style="padding:0.95rem 1.1rem;"
                        :open="idx === 0"
                    >
                        <summary style="font-weight:800; font-size:0.9rem; color:var(--teal-950); cursor:pointer; list-style:none;">
                            {{ item.q }}
                        </summary>
                        <p style="margin-top:0.55rem; font-size:0.82rem; line-height:1.7; color:var(--ink-600);">
                            {{ item.a }}
                        </p>
                    </details>
                </div>
            </section>
        </main>

        <!-- SCREEN 2: BEFORE & AFTER CASES -->
        <main v-else-if="activeTab === 'cases'" class="m-screen">
            <div>
                <span class="eyebrow" style="margin-bottom:0.5rem;">✦ {{ t.cases.eyebrow }}</span>
                <h2 class="editorial-title" style="font-size:1.65rem; color:var(--teal-950);">{{ t.cases.title }}</h2>
            </div>

            <div class="m-segmented">
                <button
                    v-for="cat in ['all', 'hollywood', 'veneers', 'implants']"
                    :key="cat"
                    type="button"
                    class="m-seg-btn"
                    :class="{ 'is-active': caseFilter === cat }"
                    @click="caseFilter = cat"
                >
                    {{ t.cases.filters[cat] }}
                </button>
            </div>

            <article v-for="c in filteredCases" :key="c.id" class="card ba-card">
                <BeforeAfterSlider
                    :before-image="c.before_image_url"
                    :after-image="c.after_image_url"
                    :before-label="t.cases.before"
                    :after-label="t.cases.after"
                />
                <div class="ba-info">
                    <strong style="display:block; font-size:1rem; color:var(--teal-950); margin-bottom:0.35rem;">
                        {{ lang === 'ar' ? c.title_ar : c.title_en }}
                    </strong>
                    <p style="font-size:0.84rem; color:var(--ink-500); margin-bottom:0.9rem;">
                        {{ lang === 'ar' ? c.summary_ar : c.summary_en }}
                    </p>
                    <button type="button" class="btn btn--primary btn--sm" style="width:100%;" @click="goBook({ notes: lang === 'ar' ? c.title_ar : c.title_en })">
                        {{ t.cases.bookSimilar }}
                    </button>
                </div>
            </article>
        </main>

        <!-- SCREEN 3: BOOKING + COST ESTIMATOR + SMILE QUIZ -->
        <main v-else-if="activeTab === 'book'" class="m-screen">
            <div class="m-segmented">
                <button type="button" class="m-seg-btn" :class="{ 'is-active': bookSub === 'book' }" @click="bookSub = 'book'">
                    {{ lang === 'ar' ? 'حجز موعد' : 'Book Visit' }}
                </button>
                <button type="button" class="m-seg-btn" :class="{ 'is-active': bookSub === 'calc' }" @click="bookSub = 'calc'">
                    {{ lang === 'ar' ? 'خطتك العلاجية' : 'Plan Builder' }}
                </button>
                <button type="button" class="m-seg-btn" :class="{ 'is-active': bookSub === 'quiz' }" @click="bookSub = 'quiz'">
                    {{ lang === 'ar' ? 'مستشار الابتسامة' : 'Smile Quiz' }}
                </button>
            </div>

            <SmartBookingSection
                v-if="bookSub === 'book'"
                :lang="lang"
                :t="t"
                :branches="data.branches"
                :services="data.services"
                :doctors="data.doctors"
                :preselect="preselect"
            />
            <CostInstallmentCalculator
                v-else-if="bookSub === 'calc'"
                :lang="lang"
                :branches="data.branches"
                @book-quote="goBook"
            />
            <SmileAdvisorQuiz
                v-else
                :lang="lang"
                :t="t"
                @book-recommended="handleQuiz"
            />
        </main>

        <!-- SCREEN 4: GLOBAL DENTAL TOURISM VIP -->
        <main v-else-if="activeTab === 'tourism'" class="m-screen">
            <div style="background:var(--teal-950); border-radius:22px; padding:1rem; color:#fff;">
                <GlobalTourismHub :lang="lang" :branches="data.branches" />
            </div>
        </main>

        <!-- SCREEN 5: BRANCHES, REVIEWS & ADMIN -->
        <main v-else-if="activeTab === 'branches'" class="m-screen">
            <div>
                <span class="eyebrow" style="margin-bottom:0.45rem;">📍 {{ t.branches.eyebrow }}</span>
                <h2 class="editorial-title" style="font-size:1.65rem; color:var(--teal-950);">{{ t.branches.title }}</h2>
            </div>

            <article v-for="b in data.branches" :key="b.id" class="card" style="padding:1.25rem;">
                <strong style="font-size:1.05rem; color:var(--teal-950); display:block; margin-bottom:0.25rem;">
                    {{ lang === 'ar' ? b.name_ar : b.name_en }}
                </strong>
                <p style="font-size:0.84rem; color:var(--ink-500); margin-bottom:0.35rem;">{{ lang === 'ar' ? b.address_ar : b.address_en }}</p>
                <p style="font-size:0.8rem; color:var(--ink-500); margin-bottom:0.75rem;">🕒 {{ lang === 'ar' ? b.working_hours_ar : b.working_hours_en }}</p>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.45rem;">
                    <a :href="`tel:${b.phone}`" class="btn btn--primary btn--sm" style="padding-inline:0.5rem;">{{ t.branches.call }}</a>
                    <a :href="`https://wa.me/${b.whatsapp}`" target="_blank" rel="noopener" class="btn btn--whatsapp btn--sm" style="padding-inline:0.5rem;">{{ t.branches.whatsapp }}</a>
                    <a v-if="b.map_url" :href="b.map_url" target="_blank" rel="noopener" class="btn btn--outline btn--sm" style="padding-inline:0.5rem;">Maps ↗</a>
                </div>
            </article>

            <div style="margin-inline:-1rem;">
                <h3 class="m-sec-title" style="margin-bottom:0.65rem; padding-inline:1rem;">★★★★★ {{ t.reviews.title }}</h3>
                <ReviewsMarquee :reviews="data.reviews" :lang="lang" />
            </div>
        </main>

        <!-- Native Bottom Sheet for Service Details -->
        <div v-if="sheetService" class="m-sheet-backdrop" @click.self="sheetService = null">
            <div class="m-sheet">
                <div class="m-sheet-handle"></div>
                <span class="eyebrow" style="margin-bottom:0.5rem;">
                    {{ lang === 'ar' ? sheetService.duration_ar : sheetService.duration_en }} • {{ lang === 'ar' ? sheetService.visits_ar : sheetService.visits_en }}
                </span>
                <h3 class="editorial-title" style="font-size:1.5rem; color:var(--teal-950); margin-bottom:0.5rem;">
                    {{ lang === 'ar' ? sheetService.name_ar : sheetService.name_en }}
                </h3>
                <p style="font-size:0.88rem; color:var(--ink-500); margin-bottom:1.1rem;">
                    {{ lang === 'ar' ? sheetService.full_desc_ar : sheetService.full_desc_en }}
                </p>
                <ol v-if="sheetSteps.length" style="list-style:none; display:flex; flex-direction:column; gap:0.5rem; margin-bottom:1.25rem;">
                    <li v-for="(s, i) in sheetSteps" :key="i" style="display:flex; gap:0.65rem; align-items:center; padding:0.65rem 0.85rem; background:var(--bg-ivory); border-radius:12px; font-size:0.84rem;">
                        <span style="width:24px; height:24px; border-radius:50%; background:var(--teal-950); color:var(--gold-400); display:grid; place-items:center; font-size:0.74rem; font-weight:800; flex-shrink:0;">{{ i + 1 }}</span>
                        <span>{{ s }}</span>
                    </li>
                </ol>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.85rem; padding-top:0.85rem; border-top:1px solid var(--border-soft);">
                    <div>
                        <span style="font-size:0.72rem; color:var(--ink-500); display:block;">{{ lang === 'ar' ? 'خطة العلاج' : 'Clinical Plan' }}</span>
                        <strong style="font-size:0.88rem; color:var(--gold-600);">{{ lang === 'ar' ? 'مخصصة بعد التقييم' : 'Tailored After Exam' }}</strong>
                    </div>
                    <button type="button" class="btn btn--primary" style="flex:1;" @click="bookFromSheet">
                        {{ t.services.bookThis }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Clean Frosted Obsidian Bottom Tab Bar (Crisp Custom SVGs + Crawl-Friendly Links) -->
        <nav class="m-tabbar" aria-label="Mobile App Navigation">
            <a :href="hrefPrefix + '/'" class="m-tab" :class="{ 'is-active': activeTab === 'home' }" @click.prevent="switchTab('home', '/')">
                <svg class="m-tab-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 10.5 12 3l9 7.5" />
                    <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5" />
                </svg>
                <span>{{ lang === 'ar' ? 'الرئيسية' : 'Home' }}</span>
                <span class="m-tab-dot" aria-hidden="true"></span>
            </a>
            <a :href="hrefPrefix + '/cases'" class="m-tab" :class="{ 'is-active': activeTab === 'cases' }" @click.prevent="switchTab('cases', '/cases')">
                <svg class="m-tab-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="16" rx="3" />
                    <path d="M12 4v16" />
                </svg>
                <span>{{ lang === 'ar' ? 'قبل وبعد' : 'Cases' }}</span>
                <span class="m-tab-dot" aria-hidden="true"></span>
            </a>
            <a :href="hrefPrefix + '/booking'" class="m-tab m-tab--book" :class="{ 'is-active': activeTab === 'book' }" @click.prevent="openBookSub('book')">
                <svg class="m-tab-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="3" />
                    <path d="M16 3v4M8 3v4M3 10h18" />
                </svg>
                <span>{{ lang === 'ar' ? 'احجز' : 'Book' }}</span>
            </a>
            <a :href="hrefPrefix + '/tourism'" class="m-tab" :class="{ 'is-active': activeTab === 'tourism' }" @click.prevent="switchTab('tourism', '/tourism')">
                <svg class="m-tab-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M3.6 9h16.8M3.6 15h16.8M12 3a13 13 0 0 1 0 18M12 3a13 13 0 0 0 0 18" />
                </svg>
                <span>{{ lang === 'ar' ? 'السياحة' : 'Global' }}</span>
                <span class="m-tab-dot" aria-hidden="true"></span>
            </a>
            <a :href="hrefPrefix + '/branches'" class="m-tab" :class="{ 'is-active': activeTab === 'branches' }" @click.prevent="switchTab('branches', '/branches')">
                <svg class="m-tab-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z" />
                    <circle cx="12" cy="11" r="2.2" />
                </svg>
                <span>{{ lang === 'ar' ? 'الفروع' : 'Branches' }}</span>
                <span class="m-tab-dot" aria-hidden="true"></span>
            </a>
        </nav>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import BeforeAfterSlider from './BeforeAfterSlider.vue';
import CostInstallmentCalculator from './CostInstallmentCalculator.vue';
import GlobalTourismHub from './GlobalTourismHub.vue';
import ReviewsMarquee from './ReviewsMarquee.vue';
import SmartBookingSection from './SmartBookingSection.vue';
import SmileAdvisorQuiz from './SmileAdvisorQuiz.vue';

const props = defineProps({
    lang: { type: String, required: true },
    t: { type: Object, required: true },
    data: { type: Object, required: true },
});

defineEmits(['toggle-lang']);

function initialMobileTab() {
    const p = (window.location.pathname || '/').replace(/^\/(en|ar)(?=\/|$)/, '') || '/';
    if (p.startsWith('/cases')) return 'cases';
    if (p.startsWith('/booking')) return 'book';
    if (p.startsWith('/tourism') || p.startsWith('/dental-tourism')) return 'tourism';
    if (p.startsWith('/branches')) return 'branches';
    return 'home';
}

const activeTab = ref(initialMobileTab());
const bookSub = ref('book');
const caseFilter = ref('all');
const sheetService = ref(null);
const preselect = ref({});
const hrefPrefix = computed(() => (props.lang === 'en' ? '/en' : ''));

const MOBILE_FAQS = {
    ar: [
        { q: 'ما هي فروع عيادات الحياة ومواعيد العمل؟', a: 'الشيخ زايد (تريفيوم مول — 01275369963)، 6 أكتوبر (سيلا مول — 01003388715)، المهندسين (٢٩ شارع شهاب — 01112250005). من السبت للخميس حتى ١٠ مساءً.' },
        { q: 'كم تستغرق ابتسامة هوليوود الرقمية؟', a: 'من ٥ إلى ٧ أيام فقط (٢–٣ زيارات) تشمل المسح ثلاثي الأبعاد وبروفة Mock-up وتثبيت عدسات E-Max السويسرية.' },
        { q: 'هل زراعة الأسنان الموجهة 3D CBCT مؤلمة؟', a: 'لا، تتم تحت تخدير موضعي حديث بدون شق جراحي كبير خلال ٣٠–٤٥ دقيقة للزرعة بأقل فترة تعافي.' },
        { q: 'هل تتوفر سياحة علاجية لضيوف الخليج وأوروبا؟', a: 'نعم، خطة VIP متكاملة في القاهرة خلال ٥ إلى ٧ أيام مع تقييم مسبق قبل السفر وأولوية مواعيد.' },
    ],
    en: [
        { q: 'Where are Al-Hayat Dental Clinics located?', a: 'Sheikh Zayed (Trivium Mall), 6th of October (Sila Mall), and Mohandessin (29 Shehab St). Open Sat–Thu until 10:00 PM.' },
        { q: 'How long does a Digital Hollywood Smile take?', a: '5 to 7 days across 2–3 visits, including 3D scan, live Mock-up trial, and Swiss E-Max veneers.' },
        { q: 'Are 3D CBCT-guided dental implants painful?', a: 'No — performed comfortably under local anesthesia in 30–45 minutes with minimal recovery.' },
        { q: 'Do you offer Dental Tourism in Cairo?', a: 'Yes, streamlined 5–7 day VIP itineraries for guests from Saudi Arabia, UAE, Kuwait, UK, and Europe.' },
    ],
};
const mobileFaqs = computed(() => MOBILE_FAQS[props.lang] || MOBILE_FAQS.ar);

function switchTab(tab, path) {
    activeTab.value = tab;
    const target = hrefPrefix.value + (path === '/' && hrefPrefix.value ? '' : path);
    if (window.location.pathname !== target) {
        window.history.pushState({}, '', target || '/');
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

const activeBranchLabel = computed(() => {
    const first = props.data.branches?.[0];
    if (!first) return props.lang === 'ar' ? 'الشيخ زايد' : 'Sheikh Zayed';
    return props.lang === 'ar' ? first.name_ar : first.name_en;
});

const filteredCases = computed(() => {
    if (caseFilter.value === 'all') return props.data.cases || [];
    return (props.data.cases || []).filter((c) => c.category === caseFilter.value);
});

const sheetSteps = computed(() => (props.lang === 'ar' ? sheetService.value?.steps_ar : sheetService.value?.steps_en) || []);

function goBook(opts = {}) {
    preselect.value = { ...opts };
    bookSub.value = 'book';
    activeTab.value = 'book';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openBookSub(sub) {
    bookSub.value = sub;
    activeTab.value = 'book';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function bookFromSheet() {
    const id = sheetService.value?.id;
    sheetService.value = null;
    goBook({ serviceId: id });
}

function handleQuiz(slug) {
    const svc = (props.data.services || []).find((s) => s.slug === slug);
    goBook({ serviceId: svc?.id || 1 });
}
</script>
