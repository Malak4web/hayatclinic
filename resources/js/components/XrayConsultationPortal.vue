<template>
    <div class="grid-2" style="align-items:start;">
        <!-- Submit Free Online X-Ray Form -->
        <div class="form-card" style="color:var(--ink-900);">
            <div v-if="!submitted">
                <h3 style="font-size:1.35rem; color:var(--teal-900); font-weight:800; margin-bottom:1.25rem;">
                    {{ lang === 'ar' ? 'أرسل حالتك الآن واحصل على خطة علاج مجانية' : 'Submit Your Case for a Free Clinical Plan' }}
                </h3>
                <form @submit.prevent="submit" class="form-grid">
                    <div class="form-group">
                        <label class="form-label">{{ t.booking.name }} *</label>
                        <input v-model="form.patient_name" type="text" class="form-control" required />
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ t.booking.phone }} *</label>
                        <input v-model="form.patient_phone" type="tel" class="form-control" placeholder="01xxxxxxxxx" required />
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ t.booking.branch }} *</label>
                        <select v-model="form.branch_id" class="form-control" required>
                            <option v-for="b in branches" :key="b.id" :value="b.id">
                                {{ lang === 'ar' ? b.name_ar : b.name_en }}
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ lang === 'ar' ? 'نوع الاستشارة' : 'Primary Concern' }} *</label>
                        <select v-model="form.concern_type" class="form-control" required>
                            <option value="ابتسامة هوليوود وفينيرز">{{ lang === 'ar' ? 'ابتسامة هوليوود وفينيرز' : 'Hollywood Smile & Veneers' }}</option>
                            <option value="زراعة الأسنان">{{ lang === 'ar' ? 'زراعة الأسنان' : 'Dental Implants' }}</option>
                            <option value="تركيبات زيركون وعلاج جذور">{{ lang === 'ar' ? 'تركيبات زيركون وعلاج جذور' : 'Crowns & Root Canal' }}</option>
                            <option value="تبييض وعناية شاملة">{{ lang === 'ar' ? 'تبييض وعناية شاملة' : 'Whitening & General Care' }}</option>
                        </select>
                    </div>
                    <div class="form-group form-group--full">
                        <label class="form-label">{{ lang === 'ar' ? 'ارفع صورة الأشعة أو الابتسامة (اختياري)' : 'Upload X-Ray or Smile Photo (Optional)' }}</label>
                        <label class="dropzone">
                            <input type="file" accept="image/*" style="display:none;" @change="onFileChange" />
                            <div v-if="!previewUrl">
                                <strong style="display:block; color:var(--teal-900); margin-bottom:0.25rem;">{{ t.xray.uploadTitle }}</strong>
                                <span style="font-size:0.82rem; color:var(--ink-500);">{{ t.xray.uploadHint }}</span>
                            </div>
                            <div v-else style="display:flex; align-items:center; justify-content:center; gap:1rem;">
                                <img :src="previewUrl" alt="X-ray preview" style="width:76px; height:76px; object-fit:cover; border-radius:12px;" />
                                <div style="text-align:start;">
                                    <strong style="display:block; color:var(--teal-900);">{{ fileName }}</strong>
                                    <span style="font-size:0.8rem; color:var(--success);">{{ lang === 'ar' ? 'تم تجهيز الصورة للإرسال ✓' : 'Image ready to upload ✓' }}</span>
                                </div>
                            </div>
                        </label>
                    </div>
                    <div class="form-group form-group--full">
                        <label class="form-label">{{ t.booking.notes }}</label>
                        <textarea v-model="form.patient_notes" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="form-group form-group--full" style="display:flex; flex-wrap:wrap; gap:0.75rem;">
                        <button type="submit" class="btn btn--gold" :disabled="submitting" style="flex:1;">
                            {{ submitting ? (lang === 'ar' ? 'جاري الإرسال...' : 'Submitting...') : t.xray.submit }}
                        </button>
                        <a :href="whatsappQuickLink" target="_blank" rel="noopener" class="btn btn--whatsapp">
                            {{ t.xray.whatsappFast }}
                        </a>
                    </div>
                </form>
            </div>

            <div v-else style="text-align:center; padding-block:1rem;">
                <span class="eyebrow" style="background:#D1FAE5; color:#065F46; border-color:#A7F3D0;">
                    {{ lang === 'ar' ? 'تم استلام طلب الكشف بنجاح ✓' : 'Screening Request Received ✓' }}
                </span>
                <h3 style="font-size:1.5rem; color:var(--teal-900); margin-bottom:0.5rem;">
                    {{ lang === 'ar' ? 'كود المتابعة الخاص بك:' : 'Your Tracking Reference:' }}
                </h3>
                <div style="font-size:1.75rem; font-weight:800; letter-spacing:0.08em; color:var(--gold-600); padding:0.75rem 1.25rem; background:var(--bg-ivory); border-radius:14px; display:inline-block; margin-bottom:1.25rem; border:1px solid var(--border-gold);">
                    {{ submitted.reference_code }}
                </div>
                <p style="color:var(--ink-500); margin-bottom:1.5rem;">
                    {{ lang === 'ar' ? 'سيراجع الطبيب المختص حالتك خلال ٢٤ ساعة، ويمكنك متابعة الرد بالكود في أي وقت أو التواصل مباشرة على واتساب الفرع.' : 'Our specialist will review your case within 24 hours. Track your clinical plan anytime with this code or message the branch on WhatsApp.' }}
                </p>
                <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:0.75rem;">
                    <a :href="whatsappAfterSubmit" target="_blank" rel="noopener" class="btn btn--whatsapp">
                        {{ t.xray.whatsappFast }}
                    </a>
                    <button type="button" class="btn btn--outline" @click="resetForm">
                        {{ lang === 'ar' ? 'إرسال حالة أخرى' : 'Submit Another Case' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Steps + Live Plan Tracker -->
        <div style="display:flex; flex-direction:column; gap:1.5rem;">
            <div style="background:rgba(255,255,255,0.08); border:1px solid rgba(200,164,100,0.3); border-radius:var(--radius-md); padding:1.75rem;">
                <h3 style="font-size:1.2rem; color:var(--gold-400); margin-bottom:1rem;">
                    {{ lang === 'ar' ? 'كيف يعمل الكشف الأونلاين المجاني؟' : 'How Free Online Screening Works' }}
                </h3>
                <ol style="list-style:none; display:flex; flex-direction:column; gap:0.9rem;">
                    <li v-for="(s, idx) in howItWorks" :key="idx" style="display:flex; gap:0.8rem; align-items:flex-start;">
                        <span style="width:28px; height:28px; border-radius:50%; background:var(--gold-500); color:var(--teal-950); display:grid; place-items:center; font-weight:800; font-size:0.85rem; flex-shrink:0;">{{ idx + 1 }}</span>
                        <span style="color:rgba(255,255,255,0.9); font-size:0.95rem;">{{ s[lang] }}</span>
                    </li>
                </ol>
            </div>

            <div style="background:rgba(255,255,255,0.96); color:var(--ink-900); border-radius:var(--radius-md); padding:1.75rem; box-shadow:var(--shadow-md);">
                <h4 style="font-size:1.1rem; color:var(--teal-900); font-weight:800; margin-bottom:0.65rem;">
                    {{ t.xray.trackTitle }}
                </h4>
                <form @submit.prevent="track" style="display:flex; gap:0.6rem; margin-bottom:1rem;">
                    <input v-model="trackCode" type="text" class="form-control" :placeholder="t.xray.trackPlaceholder" />
                    <button type="submit" class="btn btn--primary btn--sm">{{ t.xray.trackBtn }}</button>
                </form>
                <div v-if="trackError" style="color:var(--danger); font-size:0.86rem; font-weight:700;">{{ trackError }}</div>
                <div v-if="tracked" style="padding:1rem; background:var(--bg-ivory); border-radius:14px; border:1px solid var(--border-gold);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                        <strong>{{ tracked.patient_name }}</strong>
                        <span class="status-pill" :class="`status-pill--${tracked.status}`">{{ tracked.status }}</span>
                    </div>
                    <p style="font-size:0.88rem; color:var(--ink-700); margin-bottom:0.5rem;">
                        {{ tracked.doctor_plan_notes || (lang === 'ar' ? 'جاري مراجعة حالتك من قبل الطبيب المختص حالياً.' : 'Your case is currently under specialist review.') }}
                    </p>
                    <div v-if="tracked.estimated_cost_range" style="font-size:0.86rem; font-weight:800; color:var(--gold-600);">
                        {{ lang === 'ar' ? 'التكلفة التقديرية:' : 'Estimated Range:' }} {{ tracked.estimated_cost_range }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { api } from '../api';

const props = defineProps({
    lang: { type: String, required: true },
    t: { type: Object, required: true },
    branches: { type: Array, required: true },
});

const form = reactive({
    branch_id: 1,
    patient_name: '',
    patient_phone: '',
    concern_type: 'ابتسامة هوليوود وفينيرز',
    patient_notes: '',
});

watch(
    () => props.branches,
    (list) => {
        if (list.length && !form.branch_id) form.branch_id = list[0].id;
    },
    { immediate: true }
);

const selectedFile = ref(null);
const previewUrl = ref('');
const fileName = ref('');
const submitting = ref(false);
const submitted = ref(null);

const trackCode = ref('HYT-X26-8801');
const tracked = ref(null);
const trackError = ref('');

const howItWorks = [
    { ar: 'ارفع صورة الأشعة أو الابتسامة واختر الفرع الأقرب إليك.', en: 'Upload your X-ray or smile photo and pick your nearest branch.' },
    { ar: 'يراجع الطبيب المختص حالتك بدقة خلال ٢٤ ساعة.', en: 'Our specialist evaluates your case thoroughly within 24 hours.' },
    { ar: 'تستلم خطة علاج تفصيلية وتكلفة تقديرية عبر كود المتابعة أو واتساب.', en: 'Receive a detailed treatment plan & estimate via tracking code or WhatsApp.' },
    { ar: 'خدمة مجانية تماماً بدون أي رسوم أو التزام.', en: '100% complimentary with zero obligation.' },
];

const activeBranch = computed(() => props.branches.find((b) => b.id === Number(form.branch_id)) || props.branches[0] || { whatsapp: '201275369963', name_ar: 'الشيخ زايد' });

const whatsappQuickLink = computed(() => {
    const msg = encodeURIComponent(`مرحباً عيادات حياة (${activeBranch.value.name_ar})، أرغب في عمل كشف أونلاين مجاني بالأشعة لـ: ${form.concern_type}`);
    return `https://wa.me/${activeBranch.value.whatsapp}?text=${msg}`;
});

const whatsappAfterSubmit = computed(() => {
    const code = submitted.value?.reference_code || '';
    const msg = encodeURIComponent(`مرحباً عيادات حياة، أرسلت طلب كشف أونلاين مجاني برقم متابعة: ${code} — الاسم: ${form.patient_name}`);
    return `https://wa.me/${activeBranch.value.whatsapp}?text=${msg}`;
});

function onFileChange(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    selectedFile.value = file;
    fileName.value = file.name;
    previewUrl.value = URL.createObjectURL(file);
}

async function submit() {
    submitting.value = true;
    try {
        const fd = new FormData();
        fd.append('branch_id', form.branch_id);
        fd.append('patient_name', form.patient_name);
        fd.append('patient_phone', form.patient_phone);
        fd.append('concern_type', form.concern_type);
        fd.append('patient_notes', form.patient_notes);
        if (selectedFile.value) fd.append('xray_image', selectedFile.value);
        const res = await api.submitConsultation(fd);
        submitted.value = res.consultation;
    } finally {
        submitting.value = false;
    }
}

function resetForm() {
    submitted.value = null;
    selectedFile.value = null;
    previewUrl.value = '';
    fileName.value = '';
    form.patient_name = '';
    form.patient_phone = '';
    form.patient_notes = '';
}

async function track() {
    trackError.value = '';
    tracked.value = null;
    if (!trackCode.value.trim()) return;
    try {
        const res = await api.trackConsultation(trackCode.value.trim());
        tracked.value = res.consultation;
    } catch {
        trackError.value = props.lang === 'ar' ? 'لم يتم العثور على هذا الكود. تأكد من كتابته بشكل صحيح.' : 'Tracking code not found. Please check and try again.';
    }
}
</script>
