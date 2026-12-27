<template>
    <div class="calc-shell">
        <div class="grid-2" style="align-items:center;">
            <div>
                <span class="eyebrow">
                    <span class="anim-spin-slow" style="display:inline-block;">✦</span>
                    {{ lang === 'ar' ? 'مُصمّم خطة علاجك المخصصة' : 'Bespoke Treatment Plan Builder' }}
                </span>
                <h3 class="editorial-title" style="font-size:1.85rem; color:var(--teal-950); font-weight:700; margin-bottom:0.5rem;">
                    {{ lang === 'ar' ? 'صمّم خطة ابتسامتك واعرف مدة العلاج والزيارات فوراً' : 'Design Your Smile Roadmap & Timeline Instantly' }}
                </h3>
                <p style="font-size:0.92rem; color:var(--ink-500); margin-bottom:1.5rem;">
                    {{ lang === 'ar' ? 'في عيادات الحياة كل حالة لها خطة دقيقة تُحدد بعد الفحص الطبي؛ اختر هدفك الآن لتحصل على خريطة زياراتك التفصيلية.' : 'Every smile at Al-Hayat Clinics receives a bespoke clinical plan tailored after examination. Customize your goals to preview your exact journey.' }}
                </p>

                <!-- Treatment Selector (Zero Prices) -->
                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:0.65rem; margin-bottom:1.35rem;">
                    <button
                        v-for="item in treatments"
                        :key="item.key"
                        type="button"
                        class="calc-choice"
                        :class="{ 'is-active': selectedKey === item.key }"
                        @click="selectTreatment(item)"
                    >
                        <strong>{{ lang === 'ar' ? item.name_ar : item.name_en }}</strong>
                        <span>{{ lang === 'ar' ? item.grade_ar : item.grade_en }}</span>
                    </button>
                </div>

                <!-- Scope / Quantity Slider -->
                <div v-if="activeTreatment.max > 1" style="margin-bottom:1.35rem;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.45rem;">
                        <label class="form-label">{{ lang === 'ar' ? activeTreatment.slider_ar : activeTreatment.slider_en }}</label>
                        <strong style="color:var(--teal-950);">{{ quantity }} {{ lang === 'ar' ? activeTreatment.unitLabel_ar : activeTreatment.unitLabel_en }}</strong>
                    </div>
                    <input
                        v-model.number="quantity"
                        type="range"
                        :min="activeTreatment.min"
                        :max="activeTreatment.max"
                        :step="activeTreatment.step"
                        class="luxury-range"
                    />
                </div>

                <!-- Preferred Pace -->
                <div>
                    <label class="form-label" style="display:block; margin-bottom:0.5rem;">
                        {{ lang === 'ar' ? 'الجدول الزمني المفضّل لك' : 'Your Preferred Pace' }}
                    </label>
                    <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                        <button
                            v-for="p in paces"
                            :key="p.key"
                            type="button"
                            class="filter-tab"
                            :class="{ 'is-active': pace === p.key }"
                            @click="pace = p.key"
                        >
                            {{ lang === 'ar' ? p.ar : p.en }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Live Clinical Roadmap Card (Zero Prices) -->
            <div class="quote-box">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <span style="font-size:0.8rem; font-weight:700; color:var(--gold-400); text-transform:uppercase;">
                        {{ lang === 'ar' ? 'ملخص خطة العلاج المقترحة' : 'Your Tailored Clinical Roadmap' }}
                    </span>
                    <span class="currency-tag anim-breathe">3D VIP</span>
                </div>

                <div class="editorial-title" style="font-size:1.75rem; font-weight:700; color:#fff; margin-bottom:0.85rem;">
                    {{ lang === 'ar' ? activeTreatment.name_ar : activeTreatment.name_en }}
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; margin-bottom:1.25rem;">
                    <div style="padding:0.8rem; border-radius:14px; background:rgba(255,255,255,0.07); border:1px solid rgba(214,182,124,0.28);">
                        <span style="font-size:0.74rem; color:rgba(255,255,255,0.72); display:block;">{{ lang === 'ar' ? 'عدد الزيارات المتوقع' : 'Expected Visits' }}</span>
                        <strong style="color:var(--gold-400); font-size:1rem;">{{ lang === 'ar' ? activeTreatment.visits_ar : activeTreatment.visits_en }}</strong>
                    </div>
                    <div style="padding:0.8rem; border-radius:14px; background:rgba(255,255,255,0.07); border:1px solid rgba(214,182,124,0.28);">
                        <span style="font-size:0.74rem; color:rgba(255,255,255,0.72); display:block;">{{ lang === 'ar' ? 'المدة الإجمالية' : 'Total Duration' }}</span>
                        <strong style="color:var(--gold-400); font-size:1rem;">{{ lang === 'ar' ? activeTreatment.duration_ar : activeTreatment.duration_en }}</strong>
                    </div>
                </div>

                <ul style="list-style:none; display:flex; flex-direction:column; gap:0.55rem; font-size:0.86rem; color:rgba(255,255,255,0.88); margin-bottom:1.5rem;">
                    <li>✓ {{ lang === 'ar' ? 'خامات سويسرية وألمانية أصلية بشهادة ضمان' : 'Authentic Swiss & German certified materials' }}</li>
                    <li>✓ {{ lang === 'ar' ? 'تصميم رقمي 3D وبروفة حية قبل البدء' : '3D Digital Smile Preview & live mock-up' }}</li>
                    <li>✓ {{ lang === 'ar' ? 'خطة سداد مرنة وتفاصيل كاملة بعد الفحص' : 'Flexible payment options confirmed upon consultation' }}</li>
                </ul>

                <div style="display:flex; flex-direction:column; gap:0.65rem;">
                    <button type="button" class="btn btn--gold" style="width:100%;" @click="bookThisPlan">
                        {{ lang === 'ar' ? 'احجز تقييمك لهذه الخطة' : 'Book Consultation for This Plan' }}
                    </button>
                    <a :href="whatsappPlanUrl" target="_blank" rel="noopener" class="btn btn--whatsapp" style="width:100%;">
                        💬 {{ lang === 'ar' ? 'استفسر عن خطتك على واتساب' : 'Discuss Plan via WhatsApp' }}
                    </a>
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

const emit = defineEmits(['book-quote']);

const treatments = [
    { key: 'veneers', serviceId: 2, name_ar: 'فينيرز E-Max سويسري', name_en: 'Swiss E-Max Veneers', grade_ar: 'خزف سويسري فائق الرقة', grade_en: 'Ultra-Thin Swiss Ceramic', visits_ar: '٢ زيارات', visits_en: '2 Visits', duration_ar: '٥ - ٧ أيام', duration_en: '5 – 7 Days', unitLabel_ar: 'عدسة', unitLabel_en: 'Veneers', slider_ar: 'النطاق التقريبي للعدسات', slider_en: 'Approximate Veneer Scope', min: 4, max: 20, step: 2, defaultQty: 8 },
    { key: 'implants', serviceId: 3, name_ar: 'زراعة أسنان موجهة 3D', name_en: '3D Guided Implants', grade_ar: 'تخطيط CBCT ثلاثي الأبعاد', grade_en: '3D CBCT Guided', visits_ar: '٢ - ٣ زيارات', visits_en: '2 – 3 Visits', duration_ar: 'إجراء سريع بدون ألم', duration_en: 'Minimally Invasive', unitLabel_ar: 'زرعة', unitLabel_en: 'Implants', slider_ar: 'عدد الأسنان المطلوب تعويضها', slider_en: 'Teeth to Restore', min: 1, max: 8, step: 1, defaultQty: 2 },
    { key: 'crowns', serviceId: 5, name_ar: 'تركيبات الزيركون التجميلية', name_en: 'Aesthetic Zirconia Crowns', grade_ar: 'زيركون ألماني متعدد الطبقات', grade_en: 'Multi-Layer German Zirconia', visits_ar: '٢ زيارات', visits_en: '2 Visits', duration_ar: '٤ - ٥ أيام', duration_en: '4 – 5 Days', unitLabel_ar: 'تاج', unitLabel_en: 'Crowns', slider_ar: 'عدد التيجان التقريبي', slider_en: 'Approximate Crowns', min: 1, max: 16, step: 1, defaultQty: 4 },
    { key: 'whitening', serviceId: 4, name_ar: 'تبييض الليزر والعناية الشاملة', name_en: 'Laser Whitening & Care', grade_ar: 'تفتيح آمن بدون حساسية', grade_en: 'Enamel-Safe Cold Laser', visits_ar: 'زيارة واحدة', visits_en: '1 Visit', duration_ar: '٤٥ دقيقة فقط', duration_en: '45 Minutes', unitLabel_ar: 'جلسة', unitLabel_en: 'Session', slider_ar: 'عدد الجلسات', slider_en: 'Sessions', min: 1, max: 1, step: 1, defaultQty: 1 },
];

const paces = [
    { key: 'express', ar: 'برنامج سريع (أسبوع واحد)', en: 'Express (1 Week)' },
    { key: 'comfortable', ar: 'خطة مريحة على مراحل', en: 'Relaxed Phased Plan' },
    { key: 'travel', ar: 'برنامج زائر من الخارج (٥ أيام)', en: '5-Day Fly-In VIP' },
];

const selectedKey = ref('veneers');
const quantity = ref(8);
const pace = ref('express');

const activeTreatment = computed(() => treatments.find((t) => t.key === selectedKey.value) || treatments[0]);

function selectTreatment(item) {
    selectedKey.value = item.key;
    quantity.value = item.defaultQty;
}

const planSummary = computed(() => {
    const name = props.lang === 'ar' ? activeTreatment.value.name_ar : activeTreatment.value.name_en;
    const paceObj = paces.find((p) => p.key === pace.value);
    const paceLabel = props.lang === 'ar' ? paceObj?.ar : paceObj?.en;
    return `${name} (${quantity.value}) — ${paceLabel}`;
});

const whatsappPlanUrl = computed(() => {
    const wa = props.branches[0]?.whatsapp || '201275369963';
    const msg = encodeURIComponent(`مرحباً عيادات الحياة، صمّمت خطتي العلاجية على الموقع: ${planSummary.value} — وأرغب في حجز تقييم ومعرفة التفاصيل.`);
    return `https://wa.me/${wa}?text=${msg}`;
});

function bookThisPlan() {
    emit('book-quote', {
        serviceId: activeTreatment.value.serviceId,
        notes: planSummary.value,
    });
}
</script>
