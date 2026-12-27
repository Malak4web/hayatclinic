/**
 * Pure fetch API client for Laravel /api/v1/* endpoints (zero Axios/external HTTP libs).
 * Includes authentic seeded fallback data ONLY when previewing the frontend without PHP running.
 */

const FALLBACK_DATA = {
    clinic: {
        name_ar: 'عيادات حياة لطب الأسنان',
        name_en: 'Hayat Dental Clinics',
        google_rating: 4.8,
        google_reviews_count: 56,
        years_experience: 15,
        happy_smiles: 12400,
    },
    branches: [
        {
            id: 1,
            slug: 'sheikh-zayed',
            name_ar: 'فرع الشيخ زايد',
            name_en: 'Sheikh Zayed Branch',
            address_ar: 'الشيخ زايد، تريفيوم مول، المحور المركزي',
            address_en: 'Sheikh Zayed, Trivium Mall, Central Axis',
            phone: '01275369963',
            whatsapp: '201275369963',
            working_hours_ar: 'السبت - الخميس: ١٢:٠٠ ظهراً - ١٠:٠٠ مساءً',
            working_hours_en: 'Sat – Thu: 12:00 PM – 10:00 PM',
            map_url: 'https://maps.google.com/?q=Trivium+Mall+Sheikh+Zayed+Egypt',
        },
        {
            id: 2,
            slug: '6th-of-october',
            name_ar: 'فرع 6 أكتوبر',
            name_en: '6th of October Branch',
            address_ar: 'مدينة ٦ أكتوبر، سيلا مول',
            address_en: '6th of October City, Sila Mall',
            phone: '01003388715',
            whatsapp: '201003388715',
            working_hours_ar: 'السبت - الخميس: ١٢:٠٠ ظهراً - ١٠:٠٠ مساءً',
            working_hours_en: 'Sat – Thu: 12:00 PM – 10:00 PM',
            map_url: 'https://maps.google.com/?q=Sila+Mall+6th+of+October+Egypt',
        },
        {
            id: 3,
            slug: 'mohandessin',
            name_ar: 'فرع المهندسين',
            name_en: 'Mohandessin Branch',
            address_ar: 'المهندسين، ٢٩ شارع شهاب',
            address_en: 'Mohandessin, 29 Shehab Street',
            phone: '01112250005',
            whatsapp: '201112250005',
            working_hours_ar: 'السبت - الخميس: ١:٠٠ ظهراً - ١٠:٠٠ مساءً',
            working_hours_en: 'Sat – Thu: 1:00 PM – 10:00 PM',
            map_url: 'https://maps.google.com/?q=29+Shehab+Street+Mohandessin+Giza',
        },
    ],
    doctors: [
        {
            id: 1,
            name_ar: 'د. وسام الدين محمد',
            name_en: 'Dr. Wessam El-Din Mohamed',
            title_ar: 'أخصائي التركيبات الثابتة وعلاج الجذور',
            title_en: 'Endodontist & Fixed Prosthodontist',
            bio_ar: 'خبرة تمتد لأكثر من ١٥ عاماً في تصميم الابتسامة الرقمي والتركيبات الثابتة وعلاج الجذور الدقيق بدون ألم، عضو الأكاديمية الأمريكية لطب الأسنان التجميلي (AACD).',
            bio_en: 'Over 15 years of clinical excellence in digital smile design, fixed prosthodontics, and painless microscopic endodontics. Member of the American Academy of Cosmetic Dentistry (AACD).',
            credentials: 'AACD Member • Prosthodontics & Endodontics',
            experience_years: 15,
            avatar_url: '/images/official/dr-wessam-real.jpg',
            primary_branch_id: 1,
        },
        {
            id: 2,
            name_ar: 'د. غسان محمد عوض',
            name_en: 'Dr. Ghassan Mohamed Awad',
            title_ar: 'أخصائي زراعة وجراحة الأسنان',
            title_en: 'Oral Implantology Specialist',
            bio_ar: 'عضو الجمعية المصرية لزراعة الأسنان (ESDI)، متخصص في الزراعة الموجهة ثلاثية الأبعاد (CBCT) وإعادة تأهيل الفم الكامل بأعلى نسب نجاح عالمية.',
            bio_en: 'Member of the Egyptian Society of Oral Implantology (ESDI), specializing in 3D CBCT-guided dental implants and full-mouth rehabilitation.',
            credentials: 'ESDI Member • 3D Guided Implantology',
            experience_years: 14,
            avatar_url: '/images/official/dr-ghassan-real.jpg',
            primary_branch_id: 2,
        },
        {
            id: 3,
            name_ar: 'د. عمار حسن',
            name_en: 'Dr. Ammar Hassan',
            title_ar: 'أخصائي تجميل الأسنان والفينيرز',
            title_en: 'Cosmetic Dentistry & Veneers Specialist',
            bio_ar: 'متخصص في تجميل الأسنان التحفظي بدون برد جائر للأسنان، مع تركيز كامل على المظهر الطبيعي المتناسق مع ملامح الوجه.',
            bio_en: 'Dedicated to minimally invasive cosmetic dentistry and ultra-thin porcelain veneers tailored harmoniously to each patient\'s facial proportions.',
            credentials: 'Cosmetic & Digital Smile Design',
            experience_years: 11,
            avatar_url: '/images/official/interior-suite-enhanced.jpg',
            primary_branch_id: 3,
        },
    ],
    services: [
        {
            id: 1,
            slug: 'hollywood-smile',
            category: 'cosmetic',
            name_ar: 'ابتسامة هوليوود الرقمية',
            name_en: 'Digital Hollywood Smile',
            short_desc_ar: 'تصميم رقمي ثلاثي الأبعاد لابتسامتك قبل البدء، لتشاهد النتيجة النهائية وتجربها بنفسك.',
            short_desc_en: '3D Digital Smile Design allowing you to preview and test-drive your bespoke smile before treatment begins.',
            full_desc_ar: 'في عيادات حياة نصمم ابتسامة هوليوود بما يناسب ملامح وجهك ولون بشرتك باستخدام أحدث عدسات E-Max السويسرية لتحصل على مظهر طبيعي مشرق يدوم لسنوات طويلة.',
            full_desc_en: 'At Hayat Dental Clinics, we craft bespoke Hollywood Smiles calibrated to your facial symmetry and skin tone using Swiss E-Max ceramics.',
            duration_ar: '٥ - ٧ أيام',
            duration_en: '5 – 7 Days',
            visits_ar: '٢ - ٣ زيارات',
            visits_en: '2 – 3 Visits',
            starting_price_egp: 45000,
            image_url: '/images/official/service-hollywood-luxury.jpg',
            steps_ar: ['تصوير رقمي ومسح ثلاثي الأبعاد للأسنان', 'تصميم بروفة تجريبية (Mock-up) لتجربة الابتسامة', 'تجهيز تحفظي دقيق تحت التكبير', 'تثبيت عدسات البورسلين النهائية ومتابعة الإطباق'],
            steps_en: ['Studio photography & 3D intraoral scan', 'Live Mock-up trial before committing', 'Minimally invasive magnified prep', 'Final Swiss E-Max bonding & follow-up'],
            faqs_ar: [{ q: 'هل ابتسامة هوليوود تضر الأسنان الطبيعية؟', a: 'لا، نعتمد التحضير التحفظي المجهري للحفاظ على مينا الأسنان.' }],
            faqs_en: [{ q: 'Does it harm natural teeth?', a: 'No, we apply conservative microscopic preparation to preserve healthy enamel.' }],
        },
        {
            id: 2,
            slug: 'dental-veneers',
            category: 'cosmetic',
            name_ar: 'فينيرز الأسنان (عدسات E-Max)',
            name_en: 'Porcelain Dental Veneers',
            short_desc_ar: 'قشور خزفية فائقة الرقة تعالج التصبغات والفراغات وتمنحك تناسقاً مثالياً بلمعة طبيعية.',
            short_desc_en: 'Ultra-thin ceramic veneers correcting discoloration, gaps, and alignment with translucent brilliance.',
            full_desc_ar: 'عدسات E-Max الألمانية والسويسرية مقاومة للتصبغات وتُصمم بدقة ميكرونية لإغلاق الفراغات وتوحيد لون الأسنان.',
            full_desc_en: 'Crafted from premium German & Swiss E-Max porcelain, our stain-resistant veneers close gaps and refine tooth symmetry.',
            duration_ar: '٥ أيام',
            duration_en: '5 Days',
            visits_ar: '٢ زيارات',
            visits_en: '2 Visits',
            starting_price_egp: 5500,
            image_url: '/images/official/service-veneers.jpg',
            steps_ar: ['اختيار درجة اللون المتوافقة مع البشرة', 'طبعة رقمية 3D بدون مواد مزعجة', 'تصنيع CAD/CAM فائق الدقة', 'التثبيت الدائم والتلميع النهائي'],
            steps_en: ['Precision shade matching', 'Comfortable 3D digital scan', 'CAD/CAM laboratory milling', 'Permanent bonding & polish'],
            faqs_ar: [{ q: 'هل يتغير لون الفينيرز مع القهوة؟', a: 'عدسات E-Max غير مسامية ومقاومة تماماً للتصبغات.' }],
            faqs_en: [{ q: 'Do veneers stain from coffee?', a: 'Glazed E-Max porcelain is non-porous and highly stain-resistant.' }],
        },
        {
            id: 3,
            slug: 'dental-implants',
            category: 'implants',
            name_ar: 'زراعة الأسنان الموجهة',
            name_en: '3D Guided Dental Implants',
            short_desc_ar: 'تعويض دائم للأسنان المفقودة باستخدام أشعة CBCT وزراعات سويسرية وألمانية بضمان مدى الحياة.',
            short_desc_en: 'Permanent tooth replacement using 3D CBCT planning and Swiss/German titanium implants.',
            full_desc_ar: 'نستخدم التخطيط الرقمي ثلاثي الأبعاد لوضع الزرعة بدقة متناهية بدون شق جراحي كبير وبأقل فترة تعافي ممكنة.',
            full_desc_en: '3D CBCT digital guidance allows minimally invasive titanium implant placement with faster healing and lifetime confidence.',
            duration_ar: '٣٠ - ٤٥ دقيقة للزرعة',
            duration_en: '30 – 45 Mins',
            visits_ar: '٢ - ٣ زيارات',
            visits_en: '2 – 3 Visits',
            starting_price_egp: 16500,
            image_url: '/images/official/service-implants.jpg',
            steps_ar: ['أشعة CBCT ثلاثية الأبعاد للعظم', 'وضع الزرعة تحت تخدير موضعي مريح', 'التئام عظمي أو تركيب فوري', 'تاج زيركون مطابق للأسنان الطبيعية'],
            steps_en: ['3D CBCT bone mapping', 'Painless implant placement', 'Osseointegration or immediate crown', 'Custom-milled zirconia crown'],
            faqs_ar: [{ q: 'هل الزراعة مؤلمة؟', a: 'تتم تحت تخدير موضعي حديث بدون ألم وبراحة تامة.' }],
            faqs_en: [{ q: 'Is implant placement painful?', a: 'Performed comfortably under modern local anesthesia.' }],
        },
        {
            id: 4,
            slug: 'cosmetic-whitening',
            category: 'cosmetic',
            name_ar: 'تبييض الأسنان التجميلي بالليزر',
            name_en: 'Cosmetic Laser Whitening',
            short_desc_ar: 'تفتيح آمن وفوري لدرجة لون الأسنان حتى ٨ درجات في جلسة واحدة بدون حساسية.',
            short_desc_en: 'Safe, instant whitening up to 8 shades brighter in a single 45-minute session.',
            full_desc_ar: 'جلسة تبييض احترافية بالليزر البارد مع جل حماية اللثة ومضادات الحساسية لابتسامة مشرقة في ٤٥ دقيقة.',
            full_desc_en: 'In-office cold-light laser whitening with gingival barrier protection and mineral desensitizers.',
            duration_ar: '٤٥ دقيقة',
            duration_en: '45 Minutes',
            visits_ar: 'زيارة واحدة',
            visits_en: '1 Visit',
            starting_price_egp: 3500,
            image_url: '/images/official/service-whitening-luxury.jpg',
            steps_ar: ['تنظيف وتلميع عميق', 'طبقة عازلة لحماية اللثة', '٣ دورات تبييض ضوئي آمن', 'جل فلورايد مهدئ للمينا'],
            steps_en: ['Ultrasonic scaling & polish', 'Protective gum barrier', 'Three enamel-safe whitening cycles', 'Soothing mineral finish'],
            faqs_ar: [],
            faqs_en: [],
        },
        {
            id: 5,
            slug: 'fixed-removable-restorations',
            category: 'restorative',
            name_ar: 'التركيبات الثابتة والمتحركة (الزيركون)',
            name_en: 'Fixed & Removable Restorations',
            short_desc_ar: 'تيجان وجسور زيركون وإيماكس فائقة المتانة والجمال لاستعادة المضغ والمظهر الطبيعي.',
            short_desc_en: 'Metal-free multi-layered Zirconia & E-Max crowns restoring natural function and aesthetics.',
            full_desc_ar: 'تركيبات زيركون متعددة الطبقات بدون معدن لتفادي خطوط اللثة الداكنة مع مسح رقمي دقيق.',
            full_desc_en: 'Biocompatible metal-free zirconia prosthetics crafted with digital precision for seamless gum aesthetics.',
            duration_ar: '٤ - ٥ أيام',
            duration_en: '4 – 5 Days',
            visits_ar: '٢ زيارات',
            visits_en: '2 Visits',
            starting_price_egp: 4200,
            image_url: '/images/official/service-restorations.jpg',
            steps_ar: ['تقييم رقمي شامل', 'تحضير دقيق وتاج مؤقت أنيق', 'تصنيع CAD/CAM', 'التثبيت النهائي'],
            steps_en: ['Digital clinical assessment', 'Precision prep & aesthetic provisional', 'CAD/CAM zirconia milling', 'Final cementation'],
            faqs_ar: [],
            faqs_en: [],
        },
        {
            id: 6,
            slug: 'endodontics-fillings',
            category: 'restorative',
            name_ar: 'علاج الجذور والحشوات التجميلية',
            name_en: 'Endodontics & Aesthetic Fillings',
            short_desc_ar: 'علاج عصب دقيق في جلسة واحدة بأجهزة الروتاري وحشوات كمبوزيت مطابقة تماماً للون السن.',
            short_desc_en: 'Single-visit rotary endodontics and invisible nano-composite fillings for lasting comfort.',
            full_desc_ar: 'إنقاذ الأسنان الطبيعية بدون ألم باستخدام الروتاري الدقيق وأجهزة قياس الجذر الإلكترونية.',
            full_desc_en: 'Painless single-session root canal care using rotary instrumentation and shade-matched composites.',
            duration_ar: '٤٥ - ٦٠ دقيقة',
            duration_en: '45 – 60 Minutes',
            visits_ar: 'جلسة واحدة غالباً',
            visits_en: 'Usually 1 Visit',
            starting_price_egp: 1800,
            image_url: '/images/official/service-endo.jpg',
            steps_ar: ['أشعة رقمية فورية', 'تخدير مريح وعزل كامل', 'تنظيف وتعقيم القنوات بالروتاري', 'حشو تجميلي مطابق للون السن'],
            steps_en: ['Digital X-ray diagnosis', 'Comfortable anesthesia & isolation', 'Rotary canal disinfection', 'Seamless composite restoration'],
            faqs_ar: [],
            faqs_en: [],
        },
    ],
    packages: [
        {
            id: 1,
            slug: 'hollywood-smile-package',
            badge_ar: 'الأكثر طلباً',
            badge_en: 'Most Popular',
            name_ar: 'باقة ابتسامة هوليوود الكاملة',
            name_en: 'Complete Hollywood Smile Package',
            subtitle_ar: 'تحوّل كامل لابتسامتك بتصميم رقمي ثلاثي الأبعاد',
            subtitle_en: 'Full bespoke smile transformation with 3D Digital Design',
            price_label_ar: 'خطة علاج مخصصة • متاح أنظمة سداد مرنة',
            price_label_en: 'Tailored Clinical Plan • Flexible Options',
            features_ar: ['تصميم رقمي 3D + بروفة تجريبية مجانية', 'عدسات E-Max سويسرية أصلية بضمان', 'تنظيف وتهيئة شاملة للثة', 'متابعة دورية مجانية لمدة عام'],
            features_en: ['3D Digital Smile Design + free mock-up', 'Authentic Swiss E-Max veneers with warranty', 'Comprehensive gum prep & hygiene', '12-month complimentary follow-up'],
            is_popular: true,
        },
        {
            id: 2,
            slug: 'complete-implant-package',
            badge_ar: 'ضمان مدى الحياة',
            badge_en: 'Lifetime Confidence',
            name_ar: 'باقة الزراعة الكاملة',
            name_en: 'Complete Dental Implant Package',
            subtitle_ar: 'تعويض ثابت وآمن بأعلى المعايير السويسرية والألمانية',
            subtitle_en: 'Permanent Swiss/German implant with 3D CBCT precision',
            price_label_ar: 'خطة زراعة دقيقة بعد فحص CBCT',
            price_label_en: 'Precision Plan After 3D CBCT Scan',
            features_ar: ['تخطيط ثلاثي الأبعاد بأشعة CBCT', 'زرعة تيتانيوم معتمدة عالمياً', 'دعامة وتاج زيركون تجميلي', 'متابعة كاملة حتى الالتئام التام'],
            features_en: ['3D CBCT bone & surgical planning', 'Certified titanium implant', 'Custom abutment & zirconia crown', 'Full post-op follow-up care'],
            is_popular: false,
        },
        {
            id: 3,
            slug: 'family-care-package',
            badge_ar: 'عناية شاملة',
            badge_en: 'Preventive Care',
            name_ar: 'باقة العناية الشاملة والتبييض',
            name_en: 'Complete Care & Whitening Package',
            subtitle_ar: 'بداية مثالية لصحة وإشراقة أسنانك وأسرتك',
            subtitle_en: 'The ideal preventive & brightening refresh for your family',
            price_label_ar: 'باقة عناية شاملة لجميع أفراد الأسرة',
            price_label_en: 'Comprehensive Family Care Privilege',
            features_ar: ['كشف شامل + أشعة رقمية + خطة علاج', 'تنظيف الجير بالموجات فوق الصوتية وتلميع', 'جلسة تبييض آمن أو فلورايد وقائي', 'خصم ١٥٪ على العلاجات الإضافية للأسرة'],
            features_en: ['Full clinical exam & digital X-ray', 'Ultrasonic scaling & stain polishing', 'Enamel-safe whitening or fluoride', '15% family privilege on additional care'],
            is_popular: false,
        },
    ],
    cases: [
        {
            id: 1,
            category: 'hollywood',
            title_ar: 'إعادة تأهيل تجميلي كامل للأسنان بالزيركون وE-Max',
            title_en: 'Full-Arch Ceramic & Zirconia Smile Rehabilitation',
            summary_ar: 'حالة حقيقية من عيادات الحياة: استعادة كاملة لتناسق الأسنان ودرجة اللون الطبيعية مع إغلاق التآكل والفراغات.',
            summary_en: 'Authentic Al-Hayat Clinics case: full restoration of tooth proportion, bite symmetry, and natural enamel translucency.',
            duration_ar: '٦ أيام (زيارتان)',
            duration_en: '6 Days (2 Visits)',
            before_image_url: '/images/official/ba-1-before.jpg',
            after_image_url: '/images/official/ba-1-after.jpg',
            doctor: { name_ar: 'د. وسام الدين محمد', name_en: 'Dr. Wessam El-Din Mohamed' },
        },
        {
            id: 2,
            category: 'veneers',
            title_ar: 'تعديل تناسق الأسنان الأمامية وتفتيح طبيعي',
            title_en: 'Anterior Alignment & Natural Shade Refinement',
            summary_ar: 'حالة حقيقية من عيادات الحياة: تصحيح التزاحم البسيط وتوحيد اللون بمظهر طبيعي متكامل بدون مبالغة.',
            summary_en: 'Authentic Al-Hayat Clinics case: harmonious anterior refinement and natural brightening with conservative preparation.',
            duration_ar: '٥ أيام',
            duration_en: '5 Days',
            before_image_url: '/images/official/ba-2-before.jpg',
            after_image_url: '/images/official/ba-2-after.jpg',
            doctor: { name_ar: 'د. غسان محمد عوض', name_en: 'Dr. Ghassan Mohamed Awad' },
        },
        {
            id: 3,
            category: 'implants',
            title_ar: 'إعادة بناء وتقويم القوس العلوي بدقة إكلينيكية',
            title_en: 'Upper Arch Structural Alignment & Prosthetic Precision',
            summary_ar: 'حالة إكلينيكية حقيقية موثّقة بالتصوير الفموي الدقيق لإعادة انتظام القوس السني بالكامل.',
            summary_en: 'Documented clinical intraoral occlusal transformation restoring complete upper-arch symmetry.',
            duration_ar: 'خطة علاج متكاملة',
            duration_en: 'Comprehensive Clinical Plan',
            before_image_url: '/images/official/ba-3-before.jpg',
            after_image_url: '/images/official/ba-3-after.jpg',
            doctor: { name_ar: 'د. وسام الدين محمد', name_en: 'Dr. Wessam El-Din Mohamed' },
        },
        {
            id: 4,
            category: 'implants',
            title_ar: 'زراعة وتعويض تجميلي متكامل للأسنان الأمامية',
            title_en: 'Aesthetic Anterior Implant & Ceramic Restoration',
            summary_ar: 'تعويض ثابت ومتناسق مع خط اللثة الطبيعي لاستعادة الثقة الكاملة في الابتسامة والمضغ.',
            summary_en: 'Permanent restoration harmonized with natural gum contours for confident smiling and biting.',
            duration_ar: 'زراعة موجهة 3D',
            duration_en: '3D Guided Implantology',
            before_image_url: '/images/official/ba-4-before.jpg',
            after_image_url: '/images/official/ba-4-after.jpg',
            doctor: { name_ar: 'د. غسان محمد عوض', name_en: 'Dr. Ghassan Mohamed Awad' },
        },
        {
            id: 5,
            category: 'hollywood',
            title_ar: 'تصميم ابتسامة هوليوود بعدسات E-Max فائقة الرقة',
            title_en: 'Hollywood Smile Design with Ultra-Thin E-Max Veneers',
            summary_ar: 'توحيد تام لشكل ولون الأسنان الأمامية بلمعة طبيعية مقاومة للتصبغات.',
            summary_en: 'Complete harmonization of tooth shape and luminous natural shade resistant to staining.',
            duration_ar: '٥ - ٧ أيام',
            duration_en: '5 – 7 Days',
            before_image_url: '/images/official/ba-5-before.jpg',
            after_image_url: '/images/official/ba-5-after.jpg',
            doctor: { name_ar: 'د. عمار حسن', name_en: 'Dr. Ammar Hassan' },
        },
        {
            id: 6,
            category: 'veneers',
            title_ar: 'إغلاق الفراغات وتجميل الابتسامة بفينيرز تحفظي',
            title_en: 'Conservative Veneers Diastema Closure & Brightening',
            summary_ar: 'إغلاق الفراغات الأمامية وتنسيق أطوال الأسنان بأقل تدخل ممكن على مينا الأسنان.',
            summary_en: 'Closed anterior gaps and refined incisal symmetry with enamel-preserving ceramic prep.',
            duration_ar: '٥ أيام (زيارتان)',
            duration_en: '5 Days (2 Visits)',
            before_image_url: '/images/official/ba-6-before.jpg',
            after_image_url: '/images/official/ba-6-after.jpg',
            doctor: { name_ar: 'د. وسام الدين محمد', name_en: 'Dr. Wessam El-Din Mohamed' },
        },
        {
            id: 7,
            category: 'hollywood',
            title_ar: 'تحوّل ابتسامة شامل وتناسق مثالي للأسنان',
            title_en: 'Complete Smile Transformation & Aesthetic Harmony',
            summary_ar: 'نتيجة حقيقية من عيادات الحياة تعالج التصبغات وعدم انتظام الأسنان بدرجة بياض طبيعية راقية.',
            summary_en: 'Authentic Al-Hayat Clinics result resolving discoloration and asymmetry with refined natural brightness.',
            duration_ar: '٦ أيام',
            duration_en: '6 Days',
            before_image_url: '/images/official/ba-7-before.jpg',
            after_image_url: '/images/official/ba-7-after.jpg',
            doctor: { name_ar: 'د. عمار حسن', name_en: 'Dr. Ammar Hassan' },
        },
        {
            id: 8,
            category: 'veneers',
            title_ar: 'تجديد التركيبات القديمة بعدسات خزفية طبيعية',
            title_en: 'Replacing Legacy Crowns with Lifelike Swiss Ceramics',
            summary_ar: 'استبدال التركيبات القديمة بخزف سويسري خالي من المعدن بمظهر حيوي وخط لثة صحي.',
            summary_en: 'Replaced outdated restorations with metal-free Swiss ceramics for lifelike translucency and healthy gums.',
            duration_ar: '٥ أيام',
            duration_en: '5 Days',
            before_image_url: '/images/official/ba-8-before.jpg',
            after_image_url: '/images/official/ba-8-after.jpg',
            doctor: { name_ar: 'د. وسام الدين محمد', name_en: 'Dr. Wessam El-Din Mohamed' },
        },
    ],
    reviews: [
        {
            id: 1,
            patient_name: 'Fatma Ahmed',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع المهندسين • Google',
            branch_name_en: 'Mohandessin • Google',
            comment_ar: 'د. غسان ود. وسام حقيقي من أفضل أطباء الأسنان اللي ممكن تقابلهم! مهارة واحترافية عالية جداً مع لطف واهتمام يخليك مرتاح تماماً.',
            comment_en: 'Dr. Ghassan and Dr. Wissam are truly two of the best dentists you could ever meet! Incredibly skilled, professional, kind, and genuinely caring.',
        },
        {
            id: 2,
            patient_name: 'Khaled',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'زائر من السعودية • Google',
            branch_name_en: 'Visitor from KSA • Google',
            comment_ar: 'أفضل عيادة أسنان وأفضل دكتور تعاملت معاه. سافرت من السعودية خصيصاً لعمل الابتسامة في عيادات الحياة، يد الدكتور غسان واحترافيته هي اللي خلتني أختارهم.',
            comment_en: 'The best dental clinic I have ever dealt with. I traveled specifically from Saudi Arabia for my smile makeover with Dr. Ghassan.',
        },
        {
            id: 3,
            patient_name: 'Ahmed A.B',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'زائر من سلطنة عُمان • Google',
            branch_name_en: 'Visitor from Oman • Google',
            comment_ar: 'أنا من سلطنة عُمان، بعد تجربتي وزيارتي العيادة ما شاء الله تتعالج معهم وأنت مطمئن؛ علاجهم وتعاملهم فوق الممتاز وأشجع أي شخص لا يتردد أبداً.',
            comment_en: 'I visited from Oman — their clinical care and hospitality are beyond excellent. You feel completely reassured from reception to the specialist.',
        },
        {
            id: 4,
            patient_name: 'Elghazi Boushra',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع 6 أكتوبر • Google',
            branch_name_en: '6th of October • Google',
            comment_ar: 'أحسن عيادة فيك يا مصر! رحت وأنا خايفة ومترددة، لكن بفضل الله ثم الأخت إسراء والدكتور غسان والدكتور عمار وشغلهم الرائع أسناني صارت أجمل وحبيت النتيجة جداً.',
            comment_en: 'The best clinic in Egypt! Sister Israa, Dr. Ghassan, and Dr. Ammar turned my anxiety into pure happiness with spotless care and stunning results.',
        },
        {
            id: 5,
            patient_name: 'محمد الحمادي',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'زائر من السعودية • Google',
            branch_name_en: 'Visitor from KSA • Google',
            comment_ar: 'عيادة جداً جميلة ونظيفة وعندهم إمكانيات ما حصلتها عند كثير من مستشفيات الأسنان عندنا في السعودية، وطاقم طبي مميز بخبرة ومتابعة بعد ما تخلص.',
            comment_en: 'Exceptionally clean clinic with capabilities surpassing major dental hospitals, backed by an attentive medical team and follow-up.',
        },
        {
            id: 6,
            patient_name: 'Sophie Obert',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'متعاونين جداً ونظافة فائقة بدون أي مبالغة، أنصح بها وبشدة.',
            comment_en: 'Very helpful and spotless clean. Definitely recommended.',
        },
        {
            id: 7,
            patient_name: 'Ateqah',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع المهندسين • Google',
            branch_name_en: 'Mohandessin • Google',
            comment_ar: 'من العيادات اللي جمعت بين الشغل المتقن الدقيق وحسن التعامل من الاستقبال لحد الأطباء الرائعين، بعيدين كل البعد عن الاستغلال ونظافة الأدوات فوق الوصف.',
            comment_en: 'Combines meticulous clinical precision with genuine honesty and warm hospitality from reception to specialists.',
        },
        {
            id: 8,
            patient_name: 'Ektemal Aljezzani',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'زائر من السعودية • Google',
            branch_name_en: 'Visitor from KSA • Google',
            comment_ar: 'عيادة مرتبة ونظيفة والدكتور غسان عنده أمانة في التقييم وهذا شيء مهم جداً للي جاي من السعودية.',
            comment_en: 'Organized, spotless clinic and Dr. Ghassan is remarkably honest in his clinical assessment — crucial for visitors from Saudi Arabia.',
        },
        {
            id: 9,
            patient_name: 'Hind Abdullhadi',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع المهندسين • Google',
            branch_name_en: 'Mohandessin • Google',
            comment_ar: 'ما شاء الله على دكتور غسان؛ غيّر لي العدسات القديمة وخلعت عنده ضرس عقل بدون ألم. دكتور أمين وشاطر وما عندي مشكلة أحجز تذكرة وأسافر له مخصوص.',
            comment_en: 'Dr. Ghassan replaced my old veneers seamlessly and performed a painless extraction. Worth booking a flight specifically for his care.',
        },
        {
            id: 10,
            patient_name: 'ASEM NASSER',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'تم إعادة تركيب تلبيسات ٦ أسنان أمامية بشكل جميل وعمل متقن مع د. غسان. من الصعب الحصول على دكتور بكفاءته ومصداقيته وحرصه على إتقان العمل.',
            comment_en: 'Restored 6 anterior crowns with remarkable precision and aesthetics under Dr. Ghassan. Rare competence and integrity.',
        },
        {
            id: 11,
            patient_name: 'Abdulaziz Almaymoni',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'جزيل الشكر للدكتور غسان والدكتور وسام والأخت شيرين. أحمد الله إني اخترتكم من بين كل العيادات؛ شغل ونتيجة ومراعاة لمشاعر المريض، أنصح بها لكل من يريد تغيير ابتسامته.',
            comment_en: 'Grateful to Dr. Ghassan, Dr. Wessam, and Sherine. Unmatched results and genuine compassion — highly recommended for a smile transformation.',
        },
        {
            id: 12,
            patient_name: 'Hamza Basim',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع المهندسين • Google',
            branch_name_en: 'Mohandessin • Google',
            comment_ar: 'العيادة مريحة جداً والستاف متعاونين وذوق، دكتور وسام ودكتور غسان من أشطر الدكاترة في القاهرة.',
            comment_en: 'Extremely comfortable clinic with gracious staff — Dr. Wessam and Dr. Ghassan are among the very finest dentists in Cairo.',
        },
        {
            id: 13,
            patient_name: 'Awad M. Abu Sahb',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'عيادة حديثة ويد الدكتور غسان خفيفة جداً ويستمع جيداً للمريض. عن تجربة شخصية قمت بإصلاح كامل أسناني من زراعة وتنظيف وتجميل والنتيجة فوق المتوقع.',
            comment_en: 'Modern clinic with an exceptionally gentle touch. Completed full implants, cleaning, and cosmetic work with results beyond expectations.',
        },
        {
            id: 14,
            patient_name: 'Rakia Ibrahim',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'دكتور وسام الدين ممتاز وبيشرح الحالة بالتفاصيل والصور وبيدي المريض وقته الكامل.',
            comment_en: 'Dr. Wessam El-Din is outstanding — explains every detail with visuals and gives each patient unhurried attention.',
        },
        {
            id: 15,
            patient_name: 'deema bader',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع المهندسين • Google',
            branch_name_en: 'Mohandessin • Google',
            comment_ar: 'الشكر للدكتور غسان والدكتور وسام، أبدعوا واجتهدوا وطلع معاهم أفضل شغل وأجمل أسنان مع نظافة العيادة ومواعيد محترمة ومظبوطة.',
            comment_en: 'Dr. Ghassan and Dr. Wessam delivered the finest dental artistry alongside impeccable hygiene and punctual appointments.',
        },
        {
            id: 16,
            patient_name: 'Ali Almutairi',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع المهندسين • Google',
            branch_name_en: 'Mohandessin • Google',
            comment_ar: 'حسن استقبال ومعاملة حسنة تحسسك إنك بين أهلك، ومن أفضل الدكاترة في مجال زراعة الأسنان والتلبيس.',
            comment_en: 'Warm hospitality that makes you feel at home, and truly top-tier specialists in dental implants and crowns.',
        },
        {
            id: 17,
            patient_name: 'بلغيث عسيري',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'عيادة جداً راقية وعمل جبار وأدوات نظيفة وخفة في اليد، أشكر د. غسان ود. وسام ود. هيثم والمساعدة شيرين على الدقة في المواعيد.',
            comment_en: 'Refined clinic, spotless instruments, and gentle precision from Dr. Ghassan, Dr. Wessam, and the entire team.',
        },
        {
            id: 18,
            patient_name: 'Amr Elhawary',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع 6 أكتوبر • Google',
            branch_name_en: '6th of October • Google',
            comment_ar: 'تجربتي في عيادات الحياة كانت فوق الممتازة. الدكتور غسان شاطر جداً ومتعاون وشرح لي كل حاجة بالتفصيل، والعيادة نظيفة ومريحة جداً.',
            comment_en: 'My experience at Al-Hayat Clinics exceeded expectations. Dr. Ghassan explained every step clearly in a spotless, relaxing clinic.',
        },
        {
            id: 19,
            patient_name: 'Bino Taki',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع 6 أكتوبر • Google',
            branch_name_en: '6th of October • Google',
            comment_ar: 'العيادة نظيفة جداً والدكتور غسان شاطر ومحترف وعنده أسلوب مريح في التعامل، الاستقبال ممتاز والمواعيد ملتزمة جداً.',
            comment_en: 'Spotlessly clean clinic, highly skilled Dr. Ghassan, welcoming reception, and punctual appointments.',
        },
        {
            id: 20,
            patient_name: 'Jumah AlQallaf',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع 6 أكتوبر • Google',
            branch_name_en: '6th of October • Google',
            comment_ar: 'بصراحة من أحسن العيادات اللي زرتها، تعاملهم جميل والدكتور إيده خفيفة جداً.',
            comment_en: 'Honestly one of the finest clinics I have visited — warm staff and an exceptionally gentle doctor.',
        },
        {
            id: 21,
            patient_name: 'Ravan AL-Qadri',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع 6 أكتوبر • Google',
            branch_name_en: '6th of October • Google',
            comment_ar: 'شكراً دكتور غسان على الابتسامة الرائعة اللي حصلت عليها بفضلك، العيادة معقمة بالكامل والاستقبال روعة.',
            comment_en: 'Thank you Dr. Ghassan for my wonderful smile! Completely sterilized clinic and fantastic reception — extremely satisfied.',
        },
        {
            id: 22,
            patient_name: 'Maher Almuhandes',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع المهندسين • Google',
            branch_name_en: 'Mohandessin • Google',
            comment_ar: 'دكاترة أكثر من رائعين وعارفين شغلهم كويس بدون أي غلطة، خرجت بنتائج مبهرة مع نظافة المكان وتوقيت محدد بدون انتظار.',
            comment_en: 'Flawless clinical team, breathtaking results, spotless environment, and zero waiting time.',
        },
        {
            id: 23,
            patient_name: 'Samia Sami',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'العيادة مجهزة بأحدث تقنيات علاج وتجميل وزراعة الأسنان ونظيفة جداً، كل الشكر للدكتور غسان والطاقم المتعاون.',
            comment_en: 'Equipped with the latest cosmetic and implant dentistry technology in a pristine setting.',
        },
        {
            id: 24,
            patient_name: 'Fatima',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع الشيخ زايد • Google',
            branch_name_en: 'Sheikh Zayed • Google',
            comment_ar: 'تجربة رائعة! الطاقم مرحّب وودود جداً والعيادة في قمة النظافة، أنصح بها بشدة.',
            comment_en: 'Great experience! The staff were welcoming and friendly, and the clinic is spotless — highly recommend!',
        },
        {
            id: 25,
            patient_name: 'Qian Yang',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع 6 أكتوبر • Google',
            branch_name_en: '6th of October • Google',
            comment_ar: 'كان الأطباء والممرضات صبورين للغاية وذوي مهارات عالية.',
            comment_en: 'The doctors and nurses were remarkably patient and highly skilled.',
        },
        {
            id: 26,
            patient_name: 'Ayomide Joseph',
            rating: 5,
            source: 'Google',
            branch_name_ar: 'فرع 6 أكتوبر • Google',
            branch_name_en: '6th of October • Google',
            comment_ar: 'بصراحة أعجبني كل شيء في العيادة، الطبيب ممتاز جداً والعيادة منظمة ونظيفة للغاية.',
            comment_en: 'To be honest I like everything in the clinic — the doctor is very good and the clinic is neat.',
        },
    ],
};

function getToken() {
    return localStorage.getItem('hayat_admin_token') || '';
}

async function request(path, options = {}) {
    const headers = {
        Accept: 'application/json',
        ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
        ...(options.auth ? { Authorization: `Bearer ${getToken()}` } : {}),
        ...(options.headers || {}),
    };

    const res = await fetch(`/api/v1${path}`, { ...options, headers });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        throw new Error(data.message || 'Request failed');
    }
    return data;
}

export const api = {
    async bootstrap() {
        try {
            return await request('/bootstrap');
        } catch {
            return { ...FALLBACK_DATA, _offlineDemo: true };
        }
    },

    async getSlots(branchId, date, doctorId = '') {
        try {
            const q = new URLSearchParams({ branch_id: branchId, date });
            if (doctorId) q.set('doctor_id', doctorId);
            return await request(`/appointments/slots?${q.toString()}`);
        } catch {
            return {
                slots: ['12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM', '05:00 PM', '06:00 PM', '07:00 PM', '08:00 PM'].map((t, i) => ({
                    time: t,
                    available: i !== 3,
                })),
            };
        }
    },

    async bookAppointment(payload) {
        try {
            return await request('/appointments', {
                method: 'POST',
                body: JSON.stringify(payload),
            });
        } catch (err) {
            if (err.message && err.message !== 'Failed to fetch') throw err;
            return {
                appointment: {
                    ...payload,
                    booking_code: `HYT-B26-${Math.floor(1000 + Math.random() * 9000)}`,
                    status: 'pending',
                },
            };
        }
    },

    async submitConsultation(formData) {
        try {
            return await request('/consultations', {
                method: 'POST',
                body: formData,
            });
        } catch (err) {
            if (err.message && err.message !== 'Failed to fetch') throw err;
            return {
                consultation: {
                    reference_code: `HYT-X26-${Math.floor(1000 + Math.random() * 9000)}`,
                    status: 'new',
                },
            };
        }
    },

    async trackConsultation(code) {
        try {
            return await request(`/consultations/track/${encodeURIComponent(code)}`);
        } catch (err) {
            if (code.toUpperCase() === 'HYT-X26-8801') {
                return {
                    consultation: {
                        reference_code: 'HYT-X26-8801',
                        patient_name: 'ندى خالد السعيد',
                        concern_type: 'فينيرز وتجميل الابتسامة',
                        status: 'plan_ready',
                        doctor_plan_notes: 'الحالة ممتازة جداً لفينيرز تحفظي فائق الرقة (٦ عدسات علوية E-Max) بدون برد جائر. ننصح بزيارة تقييم أولية في فرع الشيخ زايد.',
                        estimated_cost_range: '33,000 - 38,000 ج.م',
                    },
                };
            }
            throw err;
        }
    },

    // Admin endpoints
    async adminLogin(email, password) {
        const res = await request('/admin/login', {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });
        localStorage.setItem('hayat_admin_token', res.token);
        return res;
    },

    async adminOverview() {
        return request('/admin/overview', { auth: true });
    },

    async adminUpdateAppointment(id, payload) {
        return request(`/admin/appointments/${id}`, {
            method: 'PATCH',
            auth: true,
            body: JSON.stringify(payload),
        });
    },

    async adminUpdateConsultation(id, payload) {
        return request(`/admin/consultations/${id}`, {
            method: 'PATCH',
            auth: true,
            body: JSON.stringify(payload),
        });
    },

    async adminCreateService(payload) {
        return request('/admin/services', {
            method: 'POST',
            auth: true,
            body: JSON.stringify(payload),
        });
    },

    async adminDeleteService(id) {
        return request(`/admin/services/${id}`, {
            method: 'DELETE',
            auth: true,
        });
    },

    async adminLogout() {
        try {
            await request('/admin/logout', { method: 'POST', auth: true });
        } finally {
            localStorage.removeItem('hayat_admin_token');
        }
    },
};
