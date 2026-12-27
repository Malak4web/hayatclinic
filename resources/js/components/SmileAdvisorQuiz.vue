<template>
    <div class="quiz-shell">
        <div class="quiz-progress">
            <div class="quiz-progress-bar" :style="{ width: `${progressPercent}%` }"></div>
        </div>

        <template v-if="step < questions.length">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                <span class="eyebrow" style="margin:0;">{{ step + 1 }} / {{ questions.length }}</span>
                <button v-if="step > 0" class="nav-link" @click="step--">
                    {{ lang === 'ar' ? 'السابق' : 'Back' }}
                </button>
            </div>
            <h3 style="font-size:1.45rem; color:var(--teal-900); font-weight:800;">
                {{ questions[step].title[lang] }}
            </h3>
            <div class="quiz-options">
                <button
                    v-for="opt in questions[step].options"
                    :key="opt.value"
                    type="button"
                    class="quiz-option"
                    :class="{ 'is-selected': answers[step] === opt.value }"
                    @click="selectOption(opt.value)"
                >
                    <strong>{{ opt.label[lang] }}</strong>
                    <span>{{ opt.desc[lang] }}</span>
                </button>
            </div>
        </template>

        <template v-else>
            <div style="text-align:center; padding-block:0.5rem;">
                <span class="eyebrow">{{ t.quiz.recLabel }}</span>
                <h3 style="font-size:1.8rem; color:var(--teal-900); font-weight:800; margin-bottom:0.75rem;">
                    {{ recommendation.title[lang] }}
                </h3>
                <p style="color:var(--ink-500); max-width:600px; margin:0 auto 1.4rem;">
                    {{ recommendation.summary[lang] }}
                </p>

                <div
                    style="display:inline-flex; flex-wrap:wrap; gap:1.25rem; justify-content:center; padding:1rem 1.5rem; border-radius:16px; background:var(--bg-ivory); border:1px solid var(--border-gold); margin-bottom:1.75rem;"
                >
                    <div>
                        <div style="font-size:0.78rem; color:var(--ink-500);">{{ t.quiz.visitsLabel }}</div>
                        <strong style="color:var(--teal-900);">{{ recommendation.visits[lang] }}</strong>
                    </div>
                    <div>
                        <div style="font-size:0.78rem; color:var(--ink-500);">{{ lang === 'ar' ? 'خامات وضمان' : 'Quality Standard' }}</div>
                        <strong style="color:var(--gold-600);">{{ lang === 'ar' ? 'سويسري وألماني معتمد' : 'Certified Swiss & German' }}</strong>
                    </div>
                </div>

                <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:0.85rem;">
                    <button type="button" class="btn btn--primary" @click="$emit('book-recommended', recommendation.serviceSlug)">
                        {{ t.quiz.bookRec }}
                    </button>
                    <button type="button" class="btn btn--outline" @click="restart">
                        {{ t.quiz.restart }}
                    </button>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    lang: { type: String, required: true },
    t: { type: Object, required: true },
});

defineEmits(['book-recommended']);

const step = ref(0);
const answers = ref({});

const questions = [
    {
        title: {
            ar: 'ما الهدف الرئيسي الذي تبحث عنه لابتسامتك؟',
            en: 'What is your primary goal for your smile?',
        },
        options: [
            { value: 'hollywood', label: { ar: 'تحوّل كامل للابتسامة (ابتسامة هوليوود)', en: 'Complete Smile Makeover (Hollywood Smile)' }, desc: { ar: 'تناسق كامل ولون مشرق طبيعي', en: 'Full symmetry and natural brilliance' } },
            { value: 'veneers', label: { ar: 'إغلاق فراغات أو تعديل شكل أسنان أمامية', en: 'Close Gaps or Refine Front Teeth' }, desc: { ar: 'عدسات فينيرز فائقة الرقة بدون برد جائر', en: 'Ultra-thin conservative porcelain veneers' } },
            { value: 'implants', label: { ar: 'تعويض سن أو ضرس مفقود بشكل دائم', en: 'Replace Missing Teeth Permanently' }, desc: { ar: 'زراعة ثلاثية الأبعاد بتيجان زيركون', en: '3D CBCT-guided titanium implants' } },
            { value: 'whitening', label: { ar: 'تفتيح وتنظيف عميق في جلسة واحدة', en: 'Brighten & Refresh in One Visit' }, desc: { ar: 'إزالة التصبغات وتبييض بالليزر الآمن', en: 'Stain removal & enamel-safe laser whitening' } },
        ],
    },
    {
        title: {
            ar: 'متى تفضّل رؤية النتيجة النهائية؟',
            en: 'What is your ideal timeline?',
        },
        options: [
            { value: 'asap', label: { ar: 'في أسرع وقت (مناسبة قريبة)', en: 'As Soon As Possible (Upcoming Event)' }, desc: { ar: 'خطة سريعة خلال أيام أو جلسة واحدة', en: 'Express timeline within days or 1 session' } },
            { value: 'gradual', label: { ar: 'خطة مريحة على مراحل', en: 'Comfortable Phased Plan' }, desc: { ar: 'دقة قصوى ومتابعة مريحة بدون استعجال', en: 'Unrushed clinical precision step by step' } },
        ],
    },
    {
        title: {
            ar: 'ما مدى قلقك من ألم جلسات الأسنان؟',
            en: 'How do you feel about dental visits?',
        },
        options: [
            { value: 'calm', label: { ar: 'مرتاح تماماً وأبحث عن أعلى جودة', en: 'Totally Comfortable — Seeking Top Quality' }, desc: { ar: 'أهتم بالخامات السويسرية والضمان', en: 'Focused on Swiss materials & longevity' } },
            { value: 'anxious', label: { ar: 'أشعر ببعض القلق وأحتاج تجربة هادئة بدون ألم', en: 'Slightly Anxious — Need Pain-Free Care' }, desc: { ar: 'تخدير موضعي مريح وأجواء هادئة', en: 'Gentle anesthesia & spa-like calm atmosphere' } },
        ],
    },
    {
        title: {
            ar: 'أي فرع من فروع عيادات حياة أقرب إليك؟',
            en: 'Which Hayat Clinic branch is closest to you?',
        },
        options: [
            { value: 'sheikh-zayed', label: { ar: 'الشيخ زايد — تريفيوم مول', en: 'Sheikh Zayed — Trivium Mall' }, desc: { ar: 'المحور المركزي • مواقف مريحة', en: 'Central Axis • Easy Parking' } },
            { value: '6th-of-october', label: { ar: '6 أكتوبر — سيلا مول', en: '6th of October — Sila Mall' }, desc: { ar: 'موقع مركزي وهادئ', en: 'Central & Accessible' } },
            { value: 'mohandessin', label: { ar: 'المهندسين — ٢٩ شارع شهاب', en: 'Mohandessin — 29 Shehab St' }, desc: { ar: 'قلب المهندسين', en: 'Heart of Mohandessin' } },
            { value: 'online', label: { ar: 'أفضّل البدء بكشف أونلاين مجاني أولاً', en: 'Start with Free Online Screening First' }, desc: { ar: 'خطة مبدئية قبل الزيارة', en: 'Preliminary plan before visiting' } },
        ],
    },
];

const progressPercent = computed(() => Math.min(100, ((step.value) / questions.length) * 100));

function selectOption(val) {
    answers.value[step.value] = val;
    step.value += 1;
}

function restart() {
    answers.value = {};
    step.value = 0;
}

const recommendation = computed(() => {
    const goal = answers.value[0];
    if (goal === 'implants') {
        return {
            serviceSlug: 'dental-implants',
            title: { ar: 'باقة زراعة الأسنان الموجهة 3D', en: '3D Guided Dental Implant Package' },
            summary: { ar: 'نرشح لك فحص CBCT ثلاثي الأبعاد مع د. غسان محمد عوض لوضع خطة زراعة سويسرية دقيقة بدون ألم وبأسرع تعافي.', en: 'We recommend a 3D CBCT scan with Dr. Ghassan Mohamed Awad for minimally invasive Swiss implant restoration.' },
            visits: { ar: '٢ - ٣ زيارات', en: '2 – 3 Visits' },
            price: { ar: '١٦,٥٠٠ ج.م / سن', en: '16,500 EGP / Tooth' },
        };
    }
    if (goal === 'whitening') {
        return {
            serviceSlug: 'cosmetic-whitening',
            title: { ar: 'باقة العناية الشاملة والتبييض بالليزر', en: 'Complete Care & Laser Whitening Package' },
            summary: { ar: 'جلسة تنظيف وتلميع عميق تليها جلسة تبييض آمنة بالليزر البارد تمنحك إشراقة فورية حتى ٨ درجات في ٤٥ دقيقة.', en: 'Deep ultrasonic cleaning followed by enamel-safe cold laser whitening for instant radiance in 45 minutes.' },
            visits: { ar: 'زيارة واحدة (٤٥ دقيقة)', en: '1 Visit (45 Mins)' },
            price: { ar: '٣,٨٠٠ ج.م', en: '3,800 EGP' },
        };
    }
    if (goal === 'veneers') {
        return {
            serviceSlug: 'dental-veneers',
            title: { ar: 'عدسات الفينيرز السويسرية E-Max التحفظية', en: 'Conservative Swiss E-Max Porcelain Veneers' },
            summary: { ar: 'نرشح لك تصميم ابتسامة رقمي وبروفة تجريبية (Mock-up) لإغلاق الفراغات وتوحيد اللون بمظهر طبيعي ١٠٠٪.', en: 'Digital Smile Design + live Mock-up trial to close gaps and refine tooth harmony with 100% natural translucency.' },
            visits: { ar: '٢ زيارات خلال ٥ أيام', en: '2 Visits over 5 Days' },
            price: { ar: '٥,٥٠٠ ج.م / عدسة', en: '5,500 EGP / Veneer' },
        };
    }
    return {
        serviceSlug: 'hollywood-smile',
        title: { ar: 'باقة ابتسامة هوليوود الرقمية الكاملة', en: 'Complete Digital Hollywood Smile Package' },
        summary: { ar: 'تصميم ثلاثي الأبعاد لابتسامتك مع د. وسام الدين محمد وتجربة البروفة الحية قبل البدء، بخامات E-Max السويسرية الأصلية.', en: 'Full 3D Digital Smile Design with Dr. Wessam El-Din Mohamed, live mock-up preview, and authentic Swiss E-Max ceramics.' },
        visits: { ar: '٢ - ٣ زيارات خلال أسبوع', en: '2 – 3 Visits within 1 Week' },
        price: { ar: 'تبدأ من ٤٥,٠٠٠ ج.م (متاح التقسيط)', en: 'From 45,000 EGP (Installments)' },
    };
});
</script>
