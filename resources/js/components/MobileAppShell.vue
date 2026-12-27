<template>
    <div class="m-app">
        <!-- Native App Top Bar -->
        <header class="m-topbar">
            <div class="m-brand" @click="activeTab = 'home'">
                <img src="/images/brand/hayat-monogram.jpg" alt="HAYAT" class="m-logo" />
                <div>
                    <span class="m-brand-title">{{ lang === 'ar' ? 'عيادات الحياة' : 'AL-HAYAT CLINICS' }}</span>
                    <button type="button" class="m-branch-pill" @click.stop="activeTab = 'branches'">
                        📍 {{ activeBranchLabel }} ▾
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
                <img src="/images/brand/reception-atelier.jpg" alt="HAYAT Dental Maison" />
                <div class="m-hero-overlay">
                    <span class="m-hero-badge">✦ {{ lang === 'ar' ? 'AACD & ESDI • ٣ فروع بغرب القاهرة' : 'AACD & ESDI • 3 West Cairo Suites' }}</span>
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
                        <button type="button" class="btn btn--ghost-light btn--sm" @click="activeTab = 'xray'">
                            {{ lang === 'ar' ? 'كشف أشعة مجاني' : 'Free X-Ray' }}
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

            <!-- Quick-Action App Stories Rail -->
            <div>
                <div class="m-sec-head">
                    <h2 class="m-sec-title">{{ lang === 'ar' ? 'اختصارات سريعة' : 'Quick Access' }}</h2>
                </div>
                <div class="m-rail">
                    <button type="button" class="m-quick-chip" @click="openBookSub('calc')">
                        <span class="m-quick-icon anim-float-sm">✦</span>
                        <span>{{ lang === 'ar' ? 'خطتك العلاجية' : 'Plan Builder' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="openXraySub('tourism')">
                        <span class="m-quick-icon anim-float">✈️</span>
                        <span>{{ lang === 'ar' ? 'سياحة علاجية' : 'Fly-In VIP' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="activeTab = 'cases'">
                        <span class="m-quick-icon anim-breathe">✨</span>
                        <span>{{ lang === 'ar' ? 'قبل وبعد' : 'Before/After' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="openBookSub('quiz')">
                        <span class="m-quick-icon">🎯</span>
                        <span>{{ lang === 'ar' ? 'مستشار الابتسامة' : 'Smile Quiz' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="openXraySub('xray')">
                        <span class="m-quick-icon">🩻</span>
                        <span>{{ lang === 'ar' ? 'كشف أونلاين' : 'Online X-Ray' }}</span>
                    </button>
                    <button type="button" class="m-quick-chip" @click="activeTab = 'branches'">
                        <span class="m-quick-icon">📍</span>
                        <span>{{ lang === 'ar' ? 'فروعنا الـ ٣' : '3 Branches' }}</span>
                    </button>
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
                            <img :src="svc.image_url || '/images/brand/suite-atelier.jpg'" :alt="lang === 'ar' ? svc.name_ar : svc.name_en" />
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

            <!-- Horizontal Swipeable Doctors Rail -->
            <div>
                <div class="m-sec-head">
                    <h2 class="m-sec-title">{{ lang === 'ar' ? 'استشاريو عيادات الحياة' : 'Senior Specialists' }}</h2>
                </div>
                <div class="m-rail">
                    <article v-for="doc in data.doctors" :key="doc.id" class="m-doctor-slide">
                        <img :src="doc.avatar_url || '/images/brand/suite-atelier.jpg'" :alt="lang === 'ar' ? doc.name_ar : doc.name_en" />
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

            <!-- Real Clinic Suite Showcase Card -->
            <div style="border-radius:22px; overflow:hidden; position:relative; min-height:210px; display:flex; align-items:flex-end; border:1px solid var(--border-gold);">
                <img src="/images/brand/suite-atelier.jpg" alt="HAYAT Suite" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;" />
                <div style="position:relative; z-index:2; width:100%; padding:2.2rem 1.15rem 1.15rem; background:linear-gradient(180deg, transparent, rgba(20,18,16,0.9)); color:#fff;">
                    <strong style="display:block; font-size:1.05rem;">{{ lang === 'ar' ? 'أجنحة علاج معقمة بمعايير أوروبية' : 'European Class-B Sterilized Suites' }}</strong>
                    <span style="font-size:0.78rem; color:rgba(255,255,255,0.8);">{{ lang === 'ar' ? 'هدوء معماري وتجربة بدون ألم في فروعنا الثلاثة.' : 'Calm architecture & pain-free precision.' }}</span>
                </div>
            </div>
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

        <!-- SCREEN 4: FREE ONLINE X-RAY + GLOBAL TOURISM -->
        <main v-else-if="activeTab === 'xray'" class="m-screen">
            <div class="m-segmented">
                <button type="button" class="m-seg-btn" :class="{ 'is-active': xraySub === 'xray' }" @click="xraySub = 'xray'">
                    🩻 {{ lang === 'ar' ? 'كشف أشعة مجاني' : 'Free X-Ray' }}
                </button>
                <button type="button" class="m-seg-btn" :class="{ 'is-active': xraySub === 'tourism' }" @click="xraySub = 'tourism'">
                    ✈️ {{ lang === 'ar' ? 'السياحة العلاجية VIP' : 'Global VIP' }}
                </button>
            </div>

            <div v-if="xraySub === 'xray'" style="background:var(--teal-950); border-radius:22px; padding:1rem; color:#fff;">
                <XrayConsultationPortal :lang="lang" :t="t" :branches="data.branches" />
            </div>
            <div v-else style="background:var(--teal-950); border-radius:22px; padding:1rem; color:#fff;">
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

            <div>
                <h3 class="m-sec-title" style="margin-bottom:0.65rem;">★★★★★ {{ t.reviews.title }}</h3>
                <div class="m-rail">
                    <article v-for="rev in data.reviews" :key="rev.id" class="card" style="flex:0 0 84%; scroll-snap-align:start; padding:1.1rem;">
                        <div style="color:var(--gold-500); font-size:0.85rem; margin-bottom:0.4rem;">{{ '★'.repeat(rev.rating || 5) }}</div>
                        <p style="font-size:0.84rem; color:var(--ink-700); margin-bottom:0.6rem;">“{{ lang === 'ar' ? rev.comment_ar : rev.comment_en }}”</p>
                        <strong style="font-size:0.82rem; color:var(--teal-950);">{{ rev.patient_name }}</strong>
                    </article>
                </div>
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

        <!-- Frosted Obsidian Floating Bottom Tab Bar -->
        <nav class="m-tabbar" aria-label="Mobile App Navigation">
            <button type="button" class="m-tab" :class="{ 'is-active': activeTab === 'home' }" @click="activeTab = 'home'">
                <span class="m-tab-icon">⌂</span>
                <span>{{ lang === 'ar' ? 'الرئيسية' : 'Home' }}</span>
            </button>
            <button type="button" class="m-tab" :class="{ 'is-active': activeTab === 'cases' }" @click="activeTab = 'cases'">
                <span class="m-tab-icon">✦</span>
                <span>{{ lang === 'ar' ? 'قبل وبعد' : 'Cases' }}</span>
            </button>
            <button type="button" class="m-tab m-tab--center" :class="{ 'is-active': activeTab === 'book' }" @click="openBookSub('book')">
                <span class="m-tab-fab anim-breathe">✦</span>
                <span style="margin-top:0.2rem; color:var(--gold-400);">{{ lang === 'ar' ? 'احجز' : 'Book' }}</span>
            </button>
            <button type="button" class="m-tab" :class="{ 'is-active': activeTab === 'xray' }" @click="activeTab = 'xray'">
                <span class="m-tab-icon">🩻</span>
                <span>{{ lang === 'ar' ? 'الأشعة' : 'X-Ray' }}</span>
            </button>
            <button type="button" class="m-tab" :class="{ 'is-active': activeTab === 'branches' }" @click="activeTab = 'branches'">
                <span class="m-tab-icon">📍</span>
                <span>{{ lang === 'ar' ? 'الفروع' : 'Branches' }}</span>
            </button>
        </nav>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import BeforeAfterSlider from './BeforeAfterSlider.vue';
import CostInstallmentCalculator from './CostInstallmentCalculator.vue';
import GlobalTourismHub from './GlobalTourismHub.vue';
import SmartBookingSection from './SmartBookingSection.vue';
import SmileAdvisorQuiz from './SmileAdvisorQuiz.vue';
import XrayConsultationPortal from './XrayConsultationPortal.vue';

const props = defineProps({
    lang: { type: String, required: true },
    t: { type: Object, required: true },
    data: { type: Object, required: true },
});

defineEmits(['toggle-lang']);

const activeTab = ref('home');
const bookSub = ref('book');
const xraySub = ref('xray');
const caseFilter = ref('all');
const sheetService = ref(null);
const preselect = ref({});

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

function openXraySub(sub) {
    xraySub.value = sub;
    activeTab.value = 'xray';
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
