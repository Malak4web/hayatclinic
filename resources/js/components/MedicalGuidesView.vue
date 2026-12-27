<template>
    <main>
        <!-- SINGLE ARTICLE VIEW (/guides/:slug) -->
        <template v-if="activeGuide">
            <section class="page-hero">
                <div class="container">
                    <nav class="page-breadcrumb" aria-label="Breadcrumb">
                        <a :href="hrefPrefix + '/'" @click.prevent="$emit('navigate', '/')">{{ t.nav.home }}</a>
                        <span>/</span>
                        <a :href="hrefPrefix + '/guides'" @click.prevent="$emit('navigate', '/guides')">{{ lang === 'ar' ? 'الدليل الطبي' : 'Medical Guides' }}</a>
                        <span>/</span>
                        <span>{{ lang === 'ar' ? activeGuide.category_ar : activeGuide.category_en }}</span>
                    </nav>
                    <span class="eyebrow" style="margin-bottom:0.75rem;">
                        ✦ {{ lang === 'ar' ? activeGuide.category_ar : activeGuide.category_en }} • {{ lang === 'ar' ? activeGuide.reading_time_ar : activeGuide.reading_time_en }}
                    </span>
                    <h1 class="section-title editorial-title" style="max-width:900px;">
                        {{ lang === 'ar' ? activeGuide.title_ar : activeGuide.title_en }}
                    </h1>
                    <p class="section-subtitle" style="max-width:760px;">
                        {{ lang === 'ar' ? activeGuide.summary_ar : activeGuide.summary_en }}
                    </p>
                    <!-- E-E-A-T Clinical Review Byline -->
                    <div style="display:inline-flex; flex-wrap:wrap; align-items:center; gap:0.75rem; margin-top:1.1rem; padding:0.65rem 1.05rem; border-radius:999px; background:rgba(10,61,56,0.06); border:1px solid var(--border-gold); font-size:0.84rem;">
                        <strong style="color:var(--teal-900);">🩺 {{ lang === 'ar' ? 'مراجعة طبية:' : 'Medically Reviewed by:' }} {{ lang === 'ar' ? activeGuide.author_ar : activeGuide.author_en }}</strong>
                        <span style="color:var(--gold-600); font-weight:700;">{{ activeGuide.author_cred }}</span>
                        <span style="color:var(--ink-500);">• {{ activeGuide.updated_at }}</span>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container" style="max-width:900px;">
                    <!-- AEO Direct Answer Callout Box (Featured Snippet & AI Overview Optimized) -->
                    <div class="card" style="padding:1.5rem 1.75rem; background:var(--bg-ivory); border-inline-start:4px solid var(--gold-500); margin-bottom:2rem;">
                        <span style="display:block; font-size:0.78rem; font-weight:800; color:var(--gold-600); margin-bottom:0.45rem; letter-spacing:0.04em;">
                            ✦ {{ lang === 'ar' ? 'الخلاصة الطبية المباشرة' : 'Direct Clinical Answer' }}
                        </span>
                        <p style="font-size:1.02rem; line-height:1.85; color:var(--teal-950); font-weight:500;">
                            {{ lang === 'ar' ? activeGuide.direct_answer_ar : activeGuide.direct_answer_en }}
                        </p>
                    </div>

                    <!-- Structured Comparison Table (GEO / AI Citation Goldmine) -->
                    <div class="card" style="padding:1.5rem; margin-bottom:2rem; overflow-x:auto;">
                        <h2 class="editorial-title" style="font-size:1.45rem; color:var(--teal-900); margin-bottom:1rem;">
                            {{ lang === 'ar' ? 'مقارنة طبية سريعة وواضحة' : 'Clinical Comparison at a Glance' }}
                        </h2>
                        <table style="width:100%; border-collapse:collapse; font-size:0.92rem;">
                            <thead>
                                <tr style="background:var(--teal-950); color:#fff;">
                                    <th
                                        v-for="(h, i) in (lang === 'ar' ? activeGuide.table_headers_ar : activeGuide.table_headers_en)"
                                        :key="i"
                                        style="padding:0.85rem 1rem; text-align:start; font-weight:700;"
                                    >
                                        {{ h }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(row, rIdx) in (lang === 'ar' ? activeGuide.table_rows_ar : activeGuide.table_rows_en)"
                                    :key="rIdx"
                                    :style="{ background: rIdx % 2 === 0 ? '#fff' : 'var(--bg-ivory)' }"
                                >
                                    <td
                                        v-for="(cell, cIdx) in row"
                                        :key="cIdx"
                                        style="padding:0.85rem 1rem; border-bottom:1px solid var(--border-soft);"
                                        :style="{ fontWeight: cIdx === 0 ? '700' : '400', color: cIdx === 0 ? 'var(--teal-900)' : 'var(--ink-700)' }"
                                    >
                                        {{ cell }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Key Clinical Takeaways -->
                    <div class="card" style="padding:1.5rem 1.75rem; margin-bottom:2rem;">
                        <h2 class="editorial-title" style="font-size:1.45rem; color:var(--teal-900); margin-bottom:1rem;">
                            {{ lang === 'ar' ? 'بروتوكول عيادات الحياة المعتمد' : 'Al-Hayat Clinical Protocol Highlights' }}
                        </h2>
                        <ul class="feature-list">
                            <li v-for="(pt, idx) in (lang === 'ar' ? activeGuide.points_ar : activeGuide.points_en)" :key="idx">
                                <span class="check-dot">✓</span>
                                <span style="line-height:1.75;">{{ pt }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Conversion CTA -->
                    <div class="card" style="padding:1.75rem; background:var(--teal-950); color:#fff; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1rem;">
                        <div>
                            <strong style="display:block; font-size:1.2rem; margin-bottom:0.25rem;">
                                {{ lang === 'ar' ? 'جاهز لتقييم حالتك مع استشاريي عيادات الحياة؟' : 'Ready for a Bespoke Clinical Consultation?' }}
                            </strong>
                            <span style="font-size:0.9rem; color:rgba(255,255,255,0.8);">
                                {{ lang === 'ar' ? 'احجز الآن في الشيخ زايد أو 6 أكتوبر أو المهندسين.' : 'Book now in Sheikh Zayed, 6th of October, or Mohandessin.' }}
                            </span>
                        </div>
                        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                            <button type="button" class="btn btn--gold" @click="$emit('book')">
                                {{ t.nav.book }}
                            </button>
                            <a :href="hrefPrefix + '/guides'" class="btn btn--ghost-light" @click.prevent="$emit('navigate', '/guides')">
                                {{ lang === 'ar' ? 'كل الأدلة الطبية' : 'All Guides' }}
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </template>

        <!-- GUIDES HUB VIEW (/guides) -->
        <template v-else>
            <section class="page-hero">
                <div class="container">
                    <nav class="page-breadcrumb" aria-label="Breadcrumb">
                        <a :href="hrefPrefix + '/'" @click.prevent="$emit('navigate', '/')">{{ t.nav.home }}</a>
                        <span>/</span>
                        <span>{{ lang === 'ar' ? 'الدليل الطبي الموثّق' : 'Clinical Dental Guides' }}</span>
                    </nav>
                    <span class="eyebrow" style="margin-bottom:0.75rem;">✦ {{ lang === 'ar' ? 'بإشراف استشاريي AACD و ESDI' : 'Reviewed by AACD & ESDI Specialists' }}</span>
                    <h1 class="section-title editorial-title">
                        {{ lang === 'ar' ? 'مركز المعرفة الطبية — عيادات الحياة لطب الأسنان' : 'Clinical Dental Knowledge Hub — Al-Hayat Dental Clinics' }}
                    </h1>
                    <p class="section-subtitle" style="max-width:740px;">
                        {{ lang === 'ar' ? 'أدلة طبية شاملة ومقارنات دقيقة حول ابتسامة هوليوود، فينيرز E-Max السويسري، زراعة الأسنان الموجهة 3D، والسياحة العلاجية في مصر.' : 'Evidence-based clinical guides and comparisons on Digital Hollywood Smile, Swiss E-Max veneers, 3D CBCT implants, and Cairo dental tourism.' }}
                    </p>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(310px, 1fr)); gap:1.5rem;">
                        <article v-for="g in guides" :key="g.slug" class="card" style="padding:1.6rem; display:flex; flex-direction:column; gap:0.85rem;">
                            <span class="eyebrow" style="margin:0;">
                                {{ lang === 'ar' ? g.category_ar : g.category_en }} • {{ lang === 'ar' ? g.reading_time_ar : g.reading_time_en }}
                            </span>
                            <h2 style="font-size:1.3rem; color:var(--teal-900); line-height:1.45;">
                                <a :href="hrefPrefix + '/guides/' + g.slug" style="color:inherit; text-decoration:none;" @click.prevent="$emit('navigate', '/guides/' + g.slug)">
                                    {{ lang === 'ar' ? g.title_ar : g.title_en }}
                                </a>
                            </h2>
                            <p style="font-size:0.92rem; color:var(--ink-600); line-height:1.75; flex:1;">
                                {{ lang === 'ar' ? g.summary_ar : g.summary_en }}
                            </p>
                            <div style="font-size:0.8rem; color:var(--gold-600); font-weight:700;">
                                🩺 {{ lang === 'ar' ? g.author_ar : g.author_en }} — {{ g.author_cred }}
                            </div>
                            <a :href="hrefPrefix + '/guides/' + g.slug" class="btn btn--outline btn--sm" style="align-self:flex-start;" @click.prevent="$emit('navigate', '/guides/' + g.slug)">
                                {{ lang === 'ar' ? 'اقرأ الدليل الكامل ←' : 'Read Full Clinical Guide →' }}
                            </a>
                        </article>
                    </div>
                </div>
            </section>
        </template>
    </main>
</template>

<script setup>
import { computed } from 'vue';
import { MEDICAL_GUIDES } from '../guidesData';

const props = defineProps({
    lang: { type: String, required: true },
    t: { type: Object, required: true },
    slug: { type: String, default: '' },
});

defineEmits(['navigate', 'book']);

const guides = MEDICAL_GUIDES;
const hrefPrefix = computed(() => (props.lang === 'en' ? '/en' : ''));
const activeGuide = computed(() => (props.slug ? MEDICAL_GUIDES.find((g) => g.slug === props.slug) || null : null));
</script>
