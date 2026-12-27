<template>
    <div class="bento-grid">
        <!-- Bento 1: Wide Obsidian Digital Precision Tile -->
        <div class="bento-tile bento-tile--wide bento-tile--dark">
            <div class="bento-orbit" aria-hidden="true">
                <span class="orbit-ring orbit-ring--1"></span>
                <span class="orbit-ring orbit-ring--2"></span>
                <span class="orbit-core anim-spin-slow">✦</span>
            </div>
            <div class="bento-content">
                <span class="eyebrow eyebrow--dark" style="margin-bottom:0.65rem;">3D DIGITAL SMILE DESIGN</span>
                <h3 class="editorial-title" style="font-size:1.7rem; color:#fff; margin-bottom:0.5rem;">
                    {{ lang === 'ar' ? 'شاهد ابتسامتك الجديدة قبل أن نبدأ' : 'Preview Your New Smile Before We Begin' }}
                </h3>
                <p style="font-size:0.9rem; color:rgba(251,249,244,0.78); max-width:440px;">
                    {{ lang === 'ar' ? 'مسح رقمي ثلاثي الأبعاد وبروفة حية (Live Mock-up) لتعتمد الشكل والتناسق الطبيعي بنفسك.' : '3D intraoral scanning and a live smile mock-up so you approve every natural proportion first.' }}
                </p>
            </div>
        </div>

        <!-- Bento 2: Verified Google Rating Pulse Tile -->
        <div class="bento-tile bento-tile--brass">
            <div class="bento-icon-float anim-float">★</div>
            <div>
                <div style="font-size:2.6rem; font-weight:800; color:var(--teal-950); line-height:1;">4.8</div>
                <div style="color:var(--gold-600); letter-spacing:3px; margin-block:0.3rem;" class="anim-pulse-soft">★★★★★</div>
                <strong style="display:block; font-size:0.95rem; color:var(--teal-950);">
                    {{ lang === 'ar' ? 'تقييم موثّق على Google' : 'Verified Google Rating' }}
                </strong>
                <span style="font-size:0.8rem; color:var(--ink-500);">
                    {{ lang === 'ar' ? 'تقييمات حقيقية موثّقة من مرضانا' : 'Verified patient experiences' }}
                </span>
            </div>
        </div>

        <!-- Bento 3: Sculptural Curved Real Clinic Photo Tile -->
        <div class="bento-tile bento-tile--photo">
            <img src="/images/brand/suite-atelier.jpg" alt="عيادات الحياة" />
            <div class="bento-photo-overlay">
                <span class="bento-live-pill">
                    <span class="live-dot"></span>
                    {{ lang === 'ar' ? 'تعقيم أوروبي Class-B' : 'European Class-B Sterilization' }}
                </span>
                <strong style="font-size:1.15rem; color:#fff; display:block;">
                    {{ lang === 'ar' ? 'أجنحة علاج مصممة للهدوء التام' : 'Suites Crafted for Total Calm' }}
                </strong>
            </div>
        </div>

        <!-- Bento 4: Botanical Olive Pain-Free Care Tile -->
        <div class="bento-tile bento-tile--olive">
            <div class="bento-icon-badge anim-breathe">❖</div>
            <div>
                <h4 style="font-size:1.2rem; color:#fff; font-weight:800; margin-bottom:0.35rem;">
                    {{ lang === 'ar' ? 'تجربة علاج بدون ألم' : 'Gentle Pain-Free Protocol' }}
                </h4>
                <p style="font-size:0.85rem; color:rgba(255,255,255,0.8);">
                    {{ lang === 'ar' ? 'تخدير موضعي حديث وأجواء هادئة تزيل أي رهبة من زيارة الأسنان.' : 'Modern gentle anesthesia in a calm, welcoming sanctuary.' }}
                </p>
            </div>
        </div>

        <!-- Bento 5: Swiss Warranty & AACD/ESDI Tile (Completes Row 2 Perfectly) -->
        <div class="bento-tile bento-tile--obsidian-soft">
            <div class="bento-icon-badge anim-float-sm">🛡️</div>
            <div>
                <span style="font-size:0.72rem; font-weight:800; color:var(--gold-400); letter-spacing:0.06em; display:block; margin-bottom:0.3rem;">
                    AACD &amp; ESDI CERTIFIED
                </span>
                <h4 style="font-size:1.18rem; color:#fff; font-weight:800; margin-bottom:0.35rem;">
                    {{ lang === 'ar' ? 'جواز الضمان السويسري' : 'Swiss Warranty Passport' }}
                </h4>
                <p style="font-size:0.84rem; color:rgba(251,249,244,0.78);">
                    {{ lang === 'ar' ? 'شهادة أصالة بسيريال عالمي معتمد لكل عدسة E-Max أو زرعة تيتانيوم.' : 'Internationally verifiable serial certificate with every ceramic & implant.' }}
                </p>
            </div>
        </div>

        <!-- Bento 6: Full-Width 3-Branch Live Presence & Global Proximity Tile (Zero Empty Space) -->
        <div class="bento-tile bento-tile--full bento-tile--travertine">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem;">
                <div>
                    <span class="eyebrow" style="margin-bottom:0.55rem;">
                        <span class="anim-float-sm" style="display:inline-block;">✈️</span>
                        {{ lang === 'ar' ? '٣ فروع في القاهرة والجيزة • وجهة دولية' : '3 Flagship Branches in Cairo • Global Destination' }}
                    </span>
                    <h4 class="editorial-title" style="font-size:1.5rem; color:var(--teal-950); margin-bottom:0.4rem;">
                        {{ lang === 'ar' ? 'الشيخ زايد • 6 أكتوبر • المهندسين' : 'Sheikh Zayed • 6th of October • Mohandessin' }}
                    </h4>
                    <p style="font-size:0.88rem; color:var(--ink-500); max-width:500px;">
                        {{ lang === 'ar' ? 'فروعنا على بُعد ١٥ دقيقة فقط من المتحف المصري الكبير والأهرامات، مع جواز ضمان سويسري دولي لكل حالة.' : 'Just 15 minutes from the Grand Egyptian Museum & Pyramids, backed by our international Swiss warranty passport.' }}
                    </p>
                </div>
                <div class="bento-branch-chips">
                    <span class="branch-chip"><span class="live-dot"></span> {{ lang === 'ar' ? 'تريفيوم مول' : 'Trivium Mall' }}</span>
                    <span class="branch-chip"><span class="live-dot"></span> {{ lang === 'ar' ? 'سيلا مول' : 'Sila Mall' }}</span>
                    <span class="branch-chip"><span class="live-dot"></span> {{ lang === 'ar' ? '٢٩ ش شهاب' : '29 Shehab St' }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    lang: { type: String, required: true },
});
</script>
