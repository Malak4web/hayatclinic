<template>
    <div class="tourism-shell">
        <div class="grid-2" style="align-items:start;">
            <!-- Left: Global Value Benchmark (Zero Prices — Pure Percentage & Clinical Standards) -->
            <div class="tourism-card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom:1.25rem;">
                    <div>
                        <span class="eyebrow eyebrow--dark" style="margin-bottom:0.35rem;">
                            {{ lang === 'ar' ? 'قيمة عالمية استثنائية' : 'Global Value Advantage' }}
                        </span>
                        <h3 class="editorial-title" style="font-size:1.55rem; color:#fff; font-weight:700;">
                            {{ lang === 'ar' ? 'وفّر حتى ٧٠٪ مقارنة بالخليج وأوروبا بنفس الخامات السويسرية' : 'Save Up to 70% vs. Europe & the Gulf with Identical Swiss Materials' }}
                        </h3>
                    </div>
                    <div class="region-pills">
                        <button
                            v-for="r in regions"
                            :key="r.code"
                            type="button"
                            class="region-pill"
                            :class="{ 'is-active': selectedRegion === r.code }"
                            @click="selectedRegion = r.code"
                        >
                            {{ r.flag }} {{ lang === 'ar' ? r.name_ar : r.name_en }}
                        </button>
                    </div>
                </div>

                <div style="display:flex; flex-direction:column; gap:1rem;">
                    <div v-for="row in comparisonRows" :key="row.key" class="compare-row">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.45rem;">
                            <strong style="color:#fff; font-size:0.96rem;">{{ lang === 'ar' ? row.name_ar : row.name_en }}</strong>
                            <span class="savings-chip">
                                {{ lang === 'ar' ? `توفير حتى ${row.savingPct}%` : `Save up to ${row.savingPct}%` }}
                            </span>
                        </div>
                        <div class="compare-bars">
                            <div class="compare-bar-line">
                                <span style="font-size:0.8rem; color:var(--gold-400); font-weight:700;">
                                    {{ lang === 'ar' ? 'عيادات الحياة (القاهرة)' : 'Al-Hayat Clinics (Cairo)' }}
                                </span>
                                <span style="font-size:0.78rem; color:var(--gold-400); font-weight:700;">
                                    {{ lang === 'ar' ? row.duration_ar : row.duration_en }}
                                </span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill bar-fill--gold" :style="{ width: `${100 - row.savingPct}%` }"></div>
                            </div>
                            <div class="compare-bar-line" style="margin-top:0.35rem;">
                                <span style="font-size:0.78rem; color:rgba(255,255,255,0.65);">
                                    {{ lang === 'ar' ? `متوسط التكلفة في ${activeRegion.name_ar}` : `Average Cost in ${activeRegion.name_en}` }}
                                </span>
                                <span style="font-size:0.76rem; color:rgba(255,255,255,0.65);">100%</span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill bar-fill--muted" style="width:100%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top:1.25rem; padding:1rem 1.15rem; border-radius:14px; background:rgba(214,182,124,0.1); border:1px solid rgba(214,182,124,0.3);">
                    <div style="color:var(--gold-400); font-size:0.76rem; margin-bottom:0.25rem;">★★★★★ • {{ lang === 'ar' ? 'شهادة ضيف من السعودية وسلطنة عُمان على Google' : 'Verified GCC Guest Endorsement on Google' }}</div>
                    <p style="font-size:0.84rem; color:rgba(255,255,255,0.9); margin-bottom:0.25rem;">
                        {{ lang === 'ar'
                            ? '«سافرت من السعودية خصيصاً لعمل الابتسامة في عيادات الحياة — إمكانيات تفوق كبرى المستشفيات وتعامل يخليك مطمئن تماماً.»'
                            : '“Traveled from Saudi Arabia specifically for my smile at Al-Hayat Clinics — capabilities surpassing major hospitals with total peace of mind.”'
                        }}
                    </p>
                    <span style="font-size:0.76rem; color:var(--gold-400); font-weight:700;">— Khaled &amp; Ahmed A.B (KSA / Oman)</span>
                </div>

                <div style="margin-top:1.25rem; padding-top:1.15rem; border-top:1px solid rgba(255,255,255,0.12); display:flex; flex-wrap:wrap; gap:0.75rem; align-items:center; justify-content:space-between;">
                    <span style="font-size:0.82rem; color:rgba(255,255,255,0.78);">
                        ✦ {{ lang === 'ar' ? 'فرعا الشيخ زايد و6 أكتوبر على بُعد ١٥ دقيقة من المتحف المصري الكبير والأهرامات.' : 'Sheikh Zayed & 6th of October branches are 15 mins from the Grand Egyptian Museum & Pyramids.' }}
                    </span>
                    <a :href="vipWhatsappUrl" target="_blank" rel="noopener" class="btn btn--gold btn--sm">
                        ✈️ {{ lang === 'ar' ? 'اطلب خطة زيارتك الدولية عبر واتساب' : 'Request VIP Fly-In Plan' }}
                    </a>
                </div>
            </div>

            <!-- Right: 5-Day VIP Smile Trip Itinerary -->
            <div class="tourism-card tourism-card--light">
                <span class="eyebrow" style="margin-bottom:0.6rem;">
                    {{ lang === 'ar' ? 'برنامج الزائر الدولي VIP' : 'Fly-In VIP Protocol' }}
                </span>
                <h3 class="editorial-title" style="font-size:1.55rem; color:var(--teal-950); font-weight:700; margin-bottom:0.45rem;">
                    {{ lang === 'ar' ? 'رحلتك لابتسامة عالمية في ٥ أيام فقط' : 'Your World-Class Smile Journey in Just 5 Days' }}
                </h3>
                <p style="font-size:0.9rem; color:var(--ink-500); margin-bottom:1.35rem;">
                    {{ lang === 'ar' ? 'ننسّق لك كل تفاصيل الزيارة من التقييم المبدئي قبل السفر حتى شهادة الضمان السويسرية الدولية.' : 'We orchestrate every detail from pre-flight clinical coordination to your international Swiss ceramic warranty passport.' }}
                </p>

                <div class="itinerary-list">
                    <div v-for="(item, idx) in itinerary" :key="idx" class="itinerary-step">
                        <div class="itinerary-day">{{ item.day[lang] }}</div>
                        <div>
                            <strong style="display:block; color:var(--teal-950); font-size:0.96rem;">{{ item.title[lang] }}</strong>
                            <span style="font-size:0.84rem; color:var(--ink-500);">{{ item.desc[lang] }}</span>
                        </div>
                    </div>
                </div>

                <div class="passport-box">
                    <strong>🛡️ {{ lang === 'ar' ? 'جواز أصالة الخامات والضمان الدولي' : 'Materials Authenticity & Warranty Passport' }}</strong>
                    <span>{{ lang === 'ar' ? 'كل عدسة E-Max أو زرعة تيتانيوم تُسلّم بشهادة سيريال أصلية معتمدة عالمياً.' : 'Every Swiss E-Max veneer & titanium implant includes an internationally verifiable serial certificate.' }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    lang: { type: String, required: true },
    branches: { type: Array, required: true },
});

const selectedRegion = ref('uk');

const regions = [
    { code: 'uk', flag: '🇬🇧', name_ar: 'بريطانيا / أوروبا', name_en: 'UK / Europe', savingBase: 72 },
    { code: 'uae', flag: '🇦🇪', name_ar: 'الإمارات (دبي)', name_en: 'UAE (Dubai)', savingBase: 64 },
    { code: 'ksa', flag: '🇸🇦', name_ar: 'السعودية', name_en: 'Saudi Arabia', savingBase: 58 },
    { code: 'us', flag: '🇺🇸', name_ar: 'أمريكا', name_en: 'United States', savingBase: 75 },
];

const activeRegion = computed(() => regions.find((r) => r.code === selectedRegion.value) || regions[0]);

const comparisonRows = computed(() => [
    { key: 'hollywood', name_ar: 'ابتسامة هوليوود (عدسات E-Max سويسرية)', name_en: 'Hollywood Smile (Swiss E-Max Veneers)', duration_ar: '٥ - ٧ أيام', duration_en: '5–7 Days', savingPct: activeRegion.value.savingBase },
    { key: 'implant', name_ar: 'زراعة أسنان موجهة 3D + تاج زيركون', name_en: '3D Guided Implant + Zirconia Crown', duration_ar: '٢ - ٣ زيارات', duration_en: '2–3 Visits', savingPct: Math.max(50, activeRegion.value.savingBase - 4) },
    { key: 'rehab', name_ar: 'إعادة تأهيل الفم الكامل (Full-Arch)', name_en: 'Full-Arch Aesthetic Rehabilitation', duration_ar: 'خطة VIP متكاملة', duration_en: 'VIP Full Protocol', savingPct: Math.min(76, activeRegion.value.savingBase + 2) },
]);

const itinerary = [
    {
        day: { ar: 'قبل السفر', en: 'Pre-Flight' },
        title: { ar: 'تنسيق مبدئي وخطة علاج مفصلة', en: 'Pre-Flight Coordination & Detailed Plan' },
        desc: { ar: 'تحديد عدد الأيام والمواعيد المناسبة مع فريقنا قبل حجز تذكرة الطيران.', en: 'Full clinical schedule coordinated before you book flights.' },
    },
    {
        day: { ar: 'اليوم ١', en: 'Day 1' },
        title: { ar: 'استقبال VIP + مسح ثلاثي الأبعاد 3D CBCT', en: 'VIP Welcome + 3D CBCT & Digital Scan' },
        desc: { ar: 'فحص شامل وتصميم رقمي لابتسامتك بأحدث الماسحات الضوئية في فرع الشيخ زايد.', en: 'Comprehensive 3D digital scan and bespoke smile design at Sheikh Zayed branch.' },
    },
    {
        day: { ar: 'اليوم ٢', en: 'Day 2' },
        title: { ar: 'البروفة الحية (Live Mock-up) والتحضير التحفظي', en: 'Live Smile Mock-up & Conservative Prep' },
        desc: { ar: 'تجرّب ابتسامتك الجديدة فعلياً وتعتمد الشكل واللون قبل التصنيع المعملي.', en: 'Preview and approve your exact smile proportions live before ceramic milling.' },
    },
    {
        day: { ar: 'اليوم ٤ - ٥', en: 'Day 4–5' },
        title: { ar: 'التركيب النهائي + شهادة الضمان الدولية', en: 'Final Bonding + International Warranty Card' },
        desc: { ar: 'تثبيت عدسات E-Max السويسرية، ضبط الإطباق، وجلسة مراجعة قبل السفر.', en: 'Final Swiss E-Max bonding, precision bite polish, and pre-departure checkup.' },
    },
];

const vipWhatsappUrl = computed(() => {
    const wa = props.branches[0]?.whatsapp || '201275369963';
    const msg = encodeURIComponent(
        `Hello Al-Hayat Dental Clinics VIP International Desk — I am inquiring from ${activeRegion.value.name_en} about a 5-day dental treatment plan.`
    );
    return `https://wa.me/${wa}?text=${msg}`;
});
</script>
