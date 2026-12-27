<template>
    <div v-if="service" class="modal-backdrop" @click.self="$emit('close')">
        <div class="modal-box">
            <button type="button" class="modal-close" @click="$emit('close')" aria-label="Close">×</button>

            <span class="eyebrow">{{ lang === 'ar' ? service.duration_ar : service.duration_en }} • {{ lang === 'ar' ? service.visits_ar : service.visits_en }}</span>
            <h2 style="font-size:1.75rem; color:var(--teal-900); font-weight:800; margin-bottom:0.75rem;">
                {{ lang === 'ar' ? service.name_ar : service.name_en }}
            </h2>
            <p style="color:var(--ink-500); margin-bottom:1.5rem;">
                {{ lang === 'ar' ? service.full_desc_ar : service.full_desc_en }}
            </p>

            <div v-if="steps.length" style="margin-bottom:1.5rem;">
                <h4 style="color:var(--teal-900); font-weight:800; margin-bottom:0.75rem;">{{ t.services.stepsTitle }}</h4>
                <ol style="list-style:none; display:flex; flex-direction:column; gap:0.65rem;">
                    <li v-for="(s, idx) in steps" :key="idx" style="display:flex; gap:0.75rem; align-items:center; padding:0.75rem 1rem; border-radius:12px; background:var(--bg-ivory);">
                        <span style="width:26px; height:26px; border-radius:50%; background:var(--teal-800); color:#fff; display:grid; place-items:center; font-size:0.8rem; font-weight:800; flex-shrink:0;">{{ idx + 1 }}</span>
                        <span style="font-size:0.92rem; color:var(--ink-700);">{{ s }}</span>
                    </li>
                </ol>
            </div>

            <div v-if="faqs.length" style="margin-bottom:1.75rem;">
                <h4 style="color:var(--teal-900); font-weight:800; margin-bottom:0.75rem;">{{ t.services.faqTitle }}</h4>
                <div v-for="(faq, i) in faqs" :key="i" style="padding:0.9rem 1rem; border:1px solid var(--border-soft); border-radius:12px; margin-bottom:0.6rem;">
                    <strong style="display:block; color:var(--teal-900); margin-bottom:0.25rem;">{{ faq.q }}</strong>
                    <span style="font-size:0.9rem; color:var(--ink-500);">{{ faq.a }}</span>
                </div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; padding-top:1rem; border-top:1px solid var(--border-soft);">
                <div>
                    <span style="font-size:0.8rem; color:var(--ink-500); display:block;">{{ lang === 'ar' ? 'خطة العلاج والتكلفة' : 'Treatment Plan' }}</span>
                    <strong style="font-size:1rem; color:var(--gold-600);">{{ lang === 'ar' ? 'تُحدّد بدقة بعد التقييم الطبي' : 'Tailored After Clinical Assessment' }}</strong>
                </div>
                <button type="button" class="btn btn--primary" @click="$emit('book', service)">
                    {{ t.services.bookThis }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    service: { type: Object, default: null },
    lang: { type: String, required: true },
    t: { type: Object, required: true },
});

defineEmits(['close', 'book']);

const steps = computed(() => (props.lang === 'ar' ? props.service?.steps_ar : props.service?.steps_en) || []);
const faqs = computed(() => (props.lang === 'ar' ? props.service?.faqs_ar : props.service?.faqs_en) || []);
</script>
