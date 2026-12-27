<template>
    <div class="maison-grid">
        <div class="grid-2" style="align-items:center; gap:2.5rem;">
            <!-- Visual Brand Identity Plate -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div style="border-radius:var(--radius-md); overflow:hidden; border:1px solid var(--border-gold); background:var(--teal-950); aspect-ratio:1/1; box-shadow:var(--shadow-md);">
                    <img src="/images/official/logo-luxury.jpg" alt="شعار عيادات الحياة الرسمي" style="width:100%; height:100%; object-fit:cover;" />
                </div>
                <div style="border-radius:var(--radius-md); overflow:hidden; border:1px solid var(--border-gold); aspect-ratio:1/1; box-shadow:var(--shadow-md);">
                    <img src="/images/brand/hayat-collateral.jpg" alt="HAYAT Luxury Collateral & Warranty Passport" style="width:100%; height:100%; object-fit:cover;" />
                </div>
                <div style="grid-column:1/-1; padding:1.25rem 1.4rem; border-radius:var(--radius-md); background:var(--bg-surface); border:1px solid var(--border-soft); display:flex; flex-wrap:wrap; gap:0.75rem; align-items:center; justify-content:space-between;">
                    <div v-for="sw in swatches" :key="sw.hex" style="display:flex; align-items:center; gap:0.55rem;">
                        <span :style="{ width:'26px', height:'26px', borderRadius:'50%', background:sw.hex, border:'1px solid rgba(0,0,0,0.16)', display:'inline-block' }"></span>
                        <div style="line-height:1.2;">
                            <strong style="font-size:0.78rem; display:block; color:var(--ink-900);">{{ lang === 'ar' ? sw.ar : sw.en }}</strong>
                            <span style="font-size:0.72rem; color:var(--ink-500);" dir="ltr">{{ sw.hex }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Brand Philosophy -->
            <div>
                <span class="eyebrow">✦ {{ lang === 'ar' ? 'هوية جديدة تفصل عيادات الحياة عن السوق بالكامل' : 'A Category-Defining Dental Brand' }}</span>
                <h2 class="section-title editorial-title" style="margin-bottom:0.9rem;">
                    {{ lang === 'ar' ? 'عيادات الحياة.. فخامة معمارية ودقة سويسرية لابتسامتك' : 'Al-Hayat Dental Clinics — Architectural Serenity & Swiss Precision' }}
                </h2>
                <p style="color:var(--ink-500); font-size:1rem; margin-bottom:1.5rem; line-height:1.85;">
                    {{ lang === 'ar'
                        ? 'ابتعدنا تماماً عن برودة العيادات التقليدية وألوان المستشفيات النمطية. صمّمنا هوية «عيادات الحياة» بمزيج من حجر الترافرتين الدافئ، الأوبسيديان الداكن، والذهب البرونزي المصقول لتبدأ تجربتك بالسكينة والثقة منذ اللحظة الأولى.'
                        : 'We left sterile hospital tropes behind. Crafted in warm travertine limestone, obsidian espresso, and brushed heritage brass, Al-Hayat Dental Clinics delivers Swiss clinical precision inside a serene architectural sanctuary.'
                    }}
                </p>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="card" style="padding:1.15rem;">
                        <strong style="display:block; color:var(--teal-900); margin-bottom:0.25rem;">
                            {{ lang === 'ar' ? 'شعار عيادات الحياة الذهبي' : 'Signature Al-Hayat Emblem' }}
                        </strong>
                        <span style="font-size:0.84rem; color:var(--ink-500);">
                            {{ lang === 'ar' ? 'هوية بصرية راقية محفورة على أجنحة العيادة وجواز الضمان السويسري.' : 'Refined golden emblem engraved across our suites & warranty passports.' }}
                        </span>
                    </div>
                    <div class="card" style="padding:1.15rem;">
                        <strong style="display:block; color:var(--teal-900); margin-bottom:0.25rem;">
                            {{ lang === 'ar' ? 'جواز الضمان السويسري' : 'Swiss Warranty Passport' }}
                        </strong>
                        <span style="font-size:0.84rem; color:var(--ink-500);">
                            {{ lang === 'ar' ? 'بطاقة أصالة موثّقة بسيريال عالمي لكل عدسة وزرعة.' : 'Numbered international authenticity card with every restoration.' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    lang: { type: String, required: true },
});

const swatches = [
    { hex: '#141210', ar: 'أوبسيديان', en: 'Obsidian' },
    { hex: '#F5F0E6', ar: 'ترافرتين', en: 'Travertine' },
    { hex: '#B89352', ar: 'ذهب برونزي', en: 'Heritage Brass' },
    { hex: '#3D4A3E', ar: 'زيتوني حياة', en: 'Botanical Olive' },
];
</script>
