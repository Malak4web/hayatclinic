<template>
    <main>
        <!-- DEDICATED SERVICE LANDING PAGE (/services/:slug) -->
        <template v-if="service">
            <section class="page-hero">
                <div class="container">
                    <nav class="page-breadcrumb" aria-label="Breadcrumb">
                        <a :href="hrefPrefix + '/'" @click.prevent="$emit('navigate', '/')">{{ t.nav.home }}</a>
                        <span>/</span>
                        <a :href="hrefPrefix + '/services'" @click.prevent="$emit('navigate', '/services')">{{ t.nav.services }}</a>
                        <span>/</span>
                        <span>{{ lang === 'ar' ? service.name_ar : service.name_en }}</span>
                    </nav>
                    <span class="eyebrow" style="margin-bottom:0.75rem;">
                        ✦ {{ lang === 'ar' ? service.duration_ar : service.duration_en }} • {{ lang === 'ar' ? service.visits_ar : service.visits_en }}
                    </span>
                    <h1 class="section-title editorial-title">
                        {{ lang === 'ar' ? `${service.name_ar} — عيادات الحياة لطب الأسنان` : `${service.name_en} — Al-Hayat Dental Clinics` }}
                    </h1>
                    <p class="section-subtitle" style="max-width:740px;">
                        {{ lang === 'ar' ? (service.full_desc_ar || service.short_desc_ar) : (service.full_desc_en || service.short_desc_en) }}
                    </p>
                    <div style="display:flex; gap:0.85rem; flex-wrap:wrap; margin-top:1.35rem;">
                        <button type="button" class="btn btn--primary" @click="$emit('book', { serviceId: service.id })">
                            {{ t.services.bookThis }}
                        </button>
                        <a :href="hrefPrefix + '/branches'" class="btn btn--outline" @click.prevent="$emit('navigate', '/branches')">
                            {{ lang === 'ar' ? 'الشيخ زايد • 6 أكتوبر • المهندسين' : 'Sheikh Zayed • October • Mohandessin' }}
                        </a>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container" style="max-width:960px;">
                    <div class="card" style="overflow:hidden; margin-bottom:2rem;">
                        <img
                            :src="service.image_url || '/images/brand/suite-atelier.jpg'"
                            :alt="lang === 'ar' ? `${service.name_ar} في عيادات الحياة لطب الأسنان` : `${service.name_en} at Al-Hayat Dental Clinics`"
                            style="width:100%; max-height:420px; object-fit:cover; display:block;"
                            fetchpriority="high"
                            decoding="async"
                        />
                    </div>

                    <div v-if="steps.length" class="card" style="padding:1.75rem; margin-bottom:2rem;">
                        <h2 class="editorial-title" style="font-size:1.5rem; color:var(--teal-900); margin-bottom:1.1rem;">
                            {{ t.services.stepsTitle }}
                        </h2>
                        <ol style="list-style:none; display:flex; flex-direction:column; gap:0.75rem; padding:0;">
                            <li v-for="(step, idx) in steps" :key="idx" style="display:flex; gap:0.85rem; align-items:center; padding:0.9rem 1.1rem; background:var(--bg-ivory); border-radius:14px;">
                                <span style="width:30px; height:30px; border-radius:50%; background:var(--teal-950); color:var(--gold-400); display:grid; place-items:center; font-weight:800; flex-shrink:0;">{{ idx + 1 }}</span>
                                <span style="font-size:0.96rem; color:var(--teal-950);">{{ step }}</span>
                            </li>
                        </ol>
                    </div>

                    <div v-if="serviceFaqs.length" class="card" style="padding:1.75rem; margin-bottom:2rem;">
                        <h2 class="editorial-title" style="font-size:1.5rem; color:var(--teal-900); margin-bottom:1rem;">
                            {{ t.services.faqTitle }}
                        </h2>
                        <details v-for="(f, i) in serviceFaqs" :key="i" open style="padding:0.85rem 0; border-bottom:1px solid var(--border-soft);">
                            <summary style="font-weight:800; color:var(--teal-900); cursor:pointer;">{{ f.q }}</summary>
                            <p style="margin-top:0.5rem; color:var(--ink-600); line-height:1.75;">{{ f.a }}</p>
                        </details>
                    </div>

                    <div style="text-align:center;">
                        <button type="button" class="btn btn--gold" @click="$emit('book', { serviceId: service.id })">
                            {{ lang === 'ar' ? `احجز استشارة ${service.name_ar} الآن` : `Book ${service.name_en} Consultation` }}
                        </button>
                    </div>
                </div>
            </section>
        </template>

        <!-- DEDICATED LOCAL BRANCH LANDING PAGE (/branches/:slug) -->
        <template v-else-if="branch">
            <section class="page-hero">
                <div class="container">
                    <nav class="page-breadcrumb" aria-label="Breadcrumb">
                        <a :href="hrefPrefix + '/'" @click.prevent="$emit('navigate', '/')">{{ t.nav.home }}</a>
                        <span>/</span>
                        <a :href="hrefPrefix + '/branches'" @click.prevent="$emit('navigate', '/branches')">{{ t.nav.branches }}</a>
                        <span>/</span>
                        <span>{{ lang === 'ar' ? branch.name_ar : branch.name_en }}</span>
                    </nav>
                    <span class="eyebrow" style="margin-bottom:0.75rem;">📍 {{ lang === 'ar' ? branch.address_ar : branch.address_en }}</span>
                    <h1 class="section-title editorial-title">
                        {{ lang === 'ar' ? `عيادات الحياة لطب الأسنان — ${branch.name_ar}` : `Al-Hayat Dental Clinics — ${branch.name_en}` }}
                    </h1>
                    <p class="section-subtitle" style="max-width:740px;">
                        {{ lang === 'ar'
                            ? `أفضل عيادة أسنان في ${branch.name_ar} (${branch.address_ar}). نقدم ابتسامة هوليوود الرقمية، فينيرز E-Max السويسرية، زراعة الأسنان الموجهة 3D، وتبييض الليزر بمعايير تعقيم أوروبية Class-B.`
                            : `Premier boutique dental clinic at ${branch.name_en} (${branch.address_en}). Digital Hollywood Smile, Swiss E-Max veneers, 3D CBCT-guided implants, and laser whitening with European Class-B sterilization.` }}
                    </p>
                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap; margin-top:1.35rem;">
                        <button type="button" class="btn btn--primary" @click="$emit('book', { branchId: branch.id })">{{ t.nav.book }}</button>
                        <a :href="`tel:${branch.phone}`" class="btn btn--outline" dir="ltr">📞 {{ branch.phone }}</a>
                        <a :href="`https://wa.me/${branch.whatsapp}`" target="_blank" rel="noopener" class="btn btn--whatsapp">{{ t.branches.whatsapp }}</a>
                        <a v-if="branch.map_url" :href="branch.map_url" target="_blank" rel="noopener" class="btn btn--outline">{{ t.branches.directions }} ↗</a>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="grid-3" style="margin-bottom:2.5rem;">
                        <div class="card" style="padding:1.4rem;">
                            <strong style="display:block; color:var(--teal-900); margin-bottom:0.35rem;">📍 {{ lang === 'ar' ? 'العنوان بالتفصيل' : 'Exact Address' }}</strong>
                            <p style="color:var(--ink-600);">{{ lang === 'ar' ? branch.address_ar : branch.address_en }}</p>
                        </div>
                        <div class="card" style="padding:1.4rem;">
                            <strong style="display:block; color:var(--teal-900); margin-bottom:0.35rem;">🕒 {{ lang === 'ar' ? 'مواعيد العمل' : 'Working Hours' }}</strong>
                            <p style="color:var(--ink-600);">{{ lang === 'ar' ? branch.working_hours_ar : branch.working_hours_en }}</p>
                        </div>
                        <div class="card" style="padding:1.4rem;">
                            <strong style="display:block; color:var(--teal-900); margin-bottom:0.35rem;">📞 {{ lang === 'ar' ? 'الحجز والواتساب المباشر' : 'Direct Phone & WhatsApp' }}</strong>
                            <p style="font-weight:800; color:var(--gold-600);" dir="ltr">{{ branch.phone }}</p>
                        </div>
                    </div>

                    <h2 class="section-title editorial-title" style="font-size:1.75rem; margin-bottom:1.25rem;">
                        {{ lang === 'ar' ? `الخدمات المتوفرة في ${branch.name_ar}` : `Treatments Available at ${branch.name_en}` }}
                    </h2>
                    <div class="grid-3">
                        <article v-for="svc in services" :key="svc.id" class="card service-card">
                            <div class="service-body">
                                <h3>
                                    <a :href="hrefPrefix + '/services/' + svc.slug" style="color:inherit; text-decoration:none;" @click.prevent="$emit('navigate', '/services/' + svc.slug)">
                                        {{ lang === 'ar' ? svc.name_ar : svc.name_en }}
                                    </a>
                                </h3>
                                <p>{{ lang === 'ar' ? svc.short_desc_ar : svc.short_desc_en }}</p>
                                <button type="button" class="btn btn--outline btn--sm" @click="$emit('book', { branchId: branch.id, serviceId: svc.id })">
                                    {{ t.services.bookThis }}
                                </button>
                            </div>
                        </article>
                    </div>
                </div>
            </section>
        </template>
    </main>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    lang: { type: String, required: true },
    t: { type: Object, required: true },
    service: { type: Object, default: null },
    branch: { type: Object, default: null },
    services: { type: Array, default: () => [] },
});

defineEmits(['navigate', 'book']);

const hrefPrefix = computed(() => (props.lang === 'en' ? '/en' : ''));
const steps = computed(() => (props.lang === 'ar' ? props.service?.steps_ar : props.service?.steps_en) || []);
const serviceFaqs = computed(() => (props.lang === 'ar' ? props.service?.faqs_ar : props.service?.faqs_en) || []);
</script>
