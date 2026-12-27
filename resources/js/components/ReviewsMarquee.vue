<template>
    <div class="marquee-wrap" dir="ltr">
        <!-- Row 1: Glides smoothly to the RIGHT -->
        <div class="marquee-row">
            <div class="marquee-track marquee-track--right">
                <article
                    v-for="(rev, idx) in row1Doubled"
                    :key="`r1-${idx}`"
                    class="marquee-card"
                    :dir="lang === 'ar' ? 'rtl' : 'ltr'"
                >
                    <div class="marquee-card-top">
                        <div class="marquee-author">
                            <span class="marquee-avatar">{{ initials(rev.patient_name) }}</span>
                            <div>
                                <strong class="marquee-name">{{ rev.patient_name }}</strong>
                                <span class="marquee-meta">{{ lang === 'ar' ? (rev.branch_name_ar || 'تقييم موثّق • Google') : (rev.branch_name_en || 'Verified Google Review') }}</span>
                            </div>
                        </div>
                        <span class="marquee-g-badge" aria-label="Google Verified">G</span>
                    </div>
                    <div class="marquee-stars">{{ '★'.repeat(rev.rating || 5) }}</div>
                    <p class="marquee-quote">“{{ lang === 'ar' ? rev.comment_ar : (rev.comment_en || rev.comment_ar) }}”</p>
                </article>
            </div>
        </div>

        <!-- Row 2: Glides smoothly in OPPOSITE direction (LEFT) -->
        <div class="marquee-row">
            <div class="marquee-track marquee-track--left">
                <article
                    v-for="(rev, idx) in row2Doubled"
                    :key="`r2-${idx}`"
                    class="marquee-card marquee-card--obsidian"
                    :dir="lang === 'ar' ? 'rtl' : 'ltr'"
                >
                    <div class="marquee-card-top">
                        <div class="marquee-author">
                            <span class="marquee-avatar marquee-avatar--gold">{{ initials(rev.patient_name) }}</span>
                            <div>
                                <strong class="marquee-name">{{ rev.patient_name }}</strong>
                                <span class="marquee-meta">{{ lang === 'ar' ? (rev.branch_name_ar || 'تقييم موثّق • Google') : (rev.branch_name_en || 'Verified Google Review') }}</span>
                            </div>
                        </div>
                        <span class="marquee-g-badge marquee-g-badge--dark" aria-label="Google Verified">G</span>
                    </div>
                    <div class="marquee-stars">{{ '★'.repeat(rev.rating || 5) }}</div>
                    <p class="marquee-quote">“{{ lang === 'ar' ? rev.comment_ar : (rev.comment_en || rev.comment_ar) }}”</p>
                </article>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    reviews: { type: Array, required: true },
    lang: { type: String, required: true },
});

const row1 = computed(() => {
    const list = props.reviews || [];
    const half = Math.ceil(list.length / 2);
    return list.length > 3 ? list.slice(0, half) : list;
});

const row2 = computed(() => {
    const list = props.reviews || [];
    const half = Math.ceil(list.length / 2);
    const second = list.slice(half);
    return second.length ? second : [...list].reverse();
});

const row1Doubled = computed(() => [...row1.value, ...row1.value]);
const row2Doubled = computed(() => [...row2.value, ...row2.value]);

function initials(name = '') {
    const parts = name.trim().split(/\s+/);
    if (!parts.length) return 'H';
    return (parts[0][0] || 'H').toUpperCase();
}
</script>
