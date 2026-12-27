<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Admin User
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@hayaclinic.com'],
            [
                'name' => 'إدارة عيادات حياة',
                'password' => Hash::make('Hayat@2026'),
                'role' => 'super_admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 2. Real 3 Branches of Hayat Dental Clinics
        $branches = [
            [
                'slug' => 'sheikh-zayed',
                'name_ar' => 'فرع الشيخ زايد',
                'name_en' => 'Sheikh Zayed Branch',
                'address_ar' => 'الشيخ زايد، تريفيوم مول، المحور المركزي',
                'address_en' => 'Sheikh Zayed, Trivium Mall, Central Axis',
                'phone' => '01275369963',
                'whatsapp' => '201275369963',
                'working_hours_ar' => 'السبت - الخميس: ١٢:٠٠ ظهراً - ١٠:٠٠ مساءً',
                'working_hours_en' => 'Sat – Thu: 12:00 PM – 10:00 PM',
                'map_url' => 'https://maps.google.com/?q=Trivium+Mall+Sheikh+Zayed+Egypt',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => '6th-of-october',
                'name_ar' => 'فرع 6 أكتوبر',
                'name_en' => '6th of October Branch',
                'address_ar' => 'مدينة ٦ أكتوبر، سيلا مول',
                'address_en' => '6th of October City, Sila Mall',
                'phone' => '01003388715',
                'whatsapp' => '201003388715',
                'working_hours_ar' => 'السبت - الخميس: ١٢:٠٠ ظهراً - ١٠:٠٠ مساءً',
                'working_hours_en' => 'Sat – Thu: 12:00 PM – 10:00 PM',
                'map_url' => 'https://maps.google.com/?q=Sila+Mall+6th+of+October+Egypt',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'mohandessin',
                'name_ar' => 'فرع المهندسين',
                'name_en' => 'Mohandessin Branch',
                'address_ar' => 'المهندسين، ٢٩ شارع شهاب',
                'address_en' => 'Mohandessin, 29 Shehab Street',
                'phone' => '01112250005',
                'whatsapp' => '201112250005',
                'working_hours_ar' => 'السبت - الخميس: ١:٠٠ ظهراً - ١٠:٠٠ مساءً',
                'working_hours_en' => 'Sat – Thu: 1:00 PM – 10:00 PM',
                'map_url' => 'https://maps.google.com/?q=29+Shehab+Street+Mohandessin+Giza',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($branches as $branch) {
            DB::table('branches')->updateOrInsert(['slug' => $branch['slug']], $branch);
        }

        $zayedId = DB::table('branches')->where('slug', 'sheikh-zayed')->value('id');
        $octoberId = DB::table('branches')->where('slug', '6th-of-october')->value('id');
        $mohandessinId = DB::table('branches')->where('slug', 'mohandessin')->value('id');

        // 3. Doctors
        $doctors = [
            [
                'slug' => 'dr-wessam-el-din',
                'name_ar' => 'د. وسام الدين محمد',
                'name_en' => 'Dr. Wessam El-Din Mohamed',
                'title_ar' => 'أخصائي التركيبات الثابتة وعلاج الجذور',
                'title_en' => 'Endodontist & Fixed Prosthodontist',
                'specialty_ar' => 'التركيبات التجميلية وعلاج الجذور الميكروسكوبي',
                'specialty_en' => 'Cosmetic Prosthodontics & Microscopic Endodontics',
                'bio_ar' => 'خبرة تمتد لأكثر من ١٥ عاماً في تصميم الابتسامة الرقمي والتركيبات الثابتة وعلاج الجذور الدقيق بدون ألم، عضو الأكاديمية الأمريكية لطب الأسنان التجميلي (AACD).',
                'bio_en' => 'Over 15 years of clinical excellence in digital smile design, fixed prosthodontics, and painless microscopic endodontics. Member of the American Academy of Cosmetic Dentistry (AACD).',
                'credentials' => 'AACD Member • Prosthodontics & Endodontics',
                'experience_years' => 15,
                'avatar_url' => '/images/official/dr-wessam-real.jpg',
                'primary_branch_id' => $zayedId,
                'is_featured' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'dr-ghassan-awad',
                'name_ar' => 'د. غسان محمد عوض',
                'name_en' => 'Dr. Ghassan Mohamed Awad',
                'title_ar' => 'أخصائي زراعة وجراحة الأسنان',
                'title_en' => 'Oral Implantology Specialist',
                'specialty_ar' => 'زراعة الأسنان الفورية والتجميلية',
                'specialty_en' => 'Immediate & Aesthetic Dental Implants',
                'bio_ar' => 'عضو الجمعية المصرية لزراعة الأسنان (ESDI)، متخصص في الزراعة الموجهة ثلاثية الأبعاد (CBCT) وإعادة تأهيل الفم الكامل بأعلى نسب نجاح عالمية.',
                'bio_en' => 'Member of the Egyptian Society of Oral Implantology (ESDI), specializing in 3D CBCT-guided dental implants and full-mouth rehabilitation with international success rates.',
                'credentials' => 'ESDI Member • 3D Guided Implantology',
                'experience_years' => 14,
                'avatar_url' => '/images/official/dr-ghassan-real.jpg',
                'primary_branch_id' => $octoberId,
                'is_featured' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'dr-ammar-hassan',
                'name_ar' => 'د. عمار حسن',
                'name_en' => 'Dr. Ammar Hassan',
                'title_ar' => 'أخصائي تجميل الأسنان والفينيرز',
                'title_en' => 'Cosmetic Dentistry & Veneers Specialist',
                'specialty_ar' => 'عدسات الفينيرز وتبييض الليزر',
                'specialty_en' => 'Porcelain Veneers & Laser Whitening',
                'bio_ar' => 'متخصص في تجميل الأسنان التحفظي بدون برد جائر للأسنان، مع تركيز كامل على المظهر الطبيعي المتناسق مع ملامح الوجه.',
                'bio_en' => 'Dedicated to minimally invasive cosmetic dentistry and ultra-thin porcelain veneers tailored harmoniously to each patient\'s facial proportions.',
                'credentials' => 'Cosmetic & Digital Smile Design',
                'experience_years' => 11,
                'avatar_url' => '/images/official/interior-suite-enhanced.jpg',
                'primary_branch_id' => $mohandessinId,
                'is_featured' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($doctors as $doc) {
            DB::table('doctors')->updateOrInsert(['slug' => $doc['slug']], $doc);
        }

        $wessamId = DB::table('doctors')->where('slug', 'dr-wessam-el-din')->value('id');
        $ghassanId = DB::table('doctors')->where('slug', 'dr-ghassan-awad')->value('id');
        $ammarId = DB::table('doctors')->where('slug', 'dr-ammar-hassan')->value('id');

        // 4. All 6 Real Services (Richly Structured)
        $services = [
            [
                'slug' => 'hollywood-smile',
                'category' => 'cosmetic',
                'name_ar' => 'ابتسامة هوليوود الرقمية',
                'name_en' => 'Digital Hollywood Smile',
                'short_desc_ar' => 'تصميم رقمي ثلاثي الأبعاد لابتسامتك قبل البدء، لتشاهد النتيجة النهائية وتجربها بنفسك.',
                'short_desc_en' => '3D Digital Smile Design allowing you to preview and test-drive your bespoke smile before treatment begins.',
                'full_desc_ar' => 'في عيادات حياة نصمم ابتسامة هوليوود بما يناسب ملامح وجهك ولون بشرتك وحركة شفتيك، باستخدام أحدث عدسات E-Max السويسرية لتحصل على مظهر طبيعي مشرق يدوم لسنوات طويلة.',
                'full_desc_en' => 'At Hayat Dental Clinics, we craft bespoke Hollywood Smiles calibrated to your facial symmetry and skin tone using Swiss E-Max ceramics for luminous, natural-looking longevity.',
                'duration_ar' => '٥ - ٧ أيام',
                'duration_en' => '5 – 7 Days',
                'visits_ar' => '٢ - ٣ زيارات',
                'visits_en' => '2 – 3 Visits',
                'starting_price_egp' => 45000,
                'image_url' => '/images/official/service-hollywood-luxury.jpg',
                'steps_ar' => json_encode([
                    'تصوير رقمي احترافي ومسح ثلاثي الأبعاد للأسنان (3D Intraoral Scan)',
                    'تصميم نموذج تجريبي (Mock-up) لتجربة الابتسامة على أرض الواقع قبل أي إجراء',
                    'تجهيز دقيق ومجهري للأسنان بأقل تدخل ممكن',
                    'تركيب عدسات البورسلين النهائية مع جلسة متابعة وتثبيت',
                ], JSON_UNESCAPED_UNICODE),
                'steps_en' => json_encode([
                    'Studio photography and 3D digital intraoral scanning',
                    'Live Mock-up trial so you preview your exact smile before committing',
                    'Minimally invasive microscopic preparation',
                    'Final ceramic bonding and bite calibration follow-up',
                ]),
                'faqs_ar' => json_encode([
                    ['q' => 'هل ابتسامة هوليوود تسبب ضرراً للأسنان الطبيعية؟', 'a' => 'لا، نعتمد تقنية التحضير التحفظي الدقيق تحت التكبير للحفاظ على مينا الأسنان الطبيعية.'],
                    ['q' => 'كم تدوم نتائج ابتسامة هوليوود؟', 'a' => 'تدوم من ١٠ إلى ١٥ عاماً وأكثر مع العناية اليومية وزيارات المتابعة الدورية.'],
                ], JSON_UNESCAPED_UNICODE),
                'faqs_en' => json_encode([
                    ['q' => 'Does a Hollywood Smile damage natural teeth?', 'a' => 'No. We use conservative, magnified preparation techniques designed to preserve healthy enamel.'],
                    ['q' => 'How long do results last?', 'a' => 'Typically 10–15+ years with regular hygiene and periodic clinic checkups.'],
                ]),
                'lead_doctor_id' => $wessamId,
                'is_featured' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'dental-veneers',
                'category' => 'cosmetic',
                'name_ar' => 'فينيرز الأسنان (عدسات E-Max)',
                'name_en' => 'Porcelain Dental Veneers',
                'short_desc_ar' => 'قشور خزفية فائقة الرقة تعالج التصبغات والفراغات وتمنحك تناسقاً مثالياً بلمعة طبيعية.',
                'short_desc_en' => 'Ultra-thin ceramic veneers correcting discoloration, gaps, and alignment with translucent natural brilliance.',
                'full_desc_ar' => 'عدسات الفينيرز من خامة E-Max الألمانية والسويسرية مقاومة للتصبغات وتُصمم بدقة ميكرونية لإغلاق الفراغات وتوحيد لون وشكل الأسنان دون أي مظهر صناعي.',
                'full_desc_en' => 'Crafted from premium German & Swiss E-Max porcelain, our stain-resistant veneers close gaps and refine tooth shape with lifelike translucency.',
                'duration_ar' => '٥ أيام',
                'duration_en' => '5 Days',
                'visits_ar' => '٢ زيارات',
                'visits_en' => '2 Visits',
                'starting_price_egp' => 5500,
                'image_url' => '/images/official/service-veneers.jpg',
                'steps_ar' => json_encode([
                    'اختيار درجة اللون المثالية المتوافقة مع بياض العين ولون البشرة',
                    'أخذ طبعة رقمية دقيقة بدون مواد مزعجة',
                    'التصنيع المعملي بتقنية CAD/CAM',
                    'التثبيت الدائم وضبط الإطباق',
                ], JSON_UNESCAPED_UNICODE),
                'steps_en' => json_encode([
                    'Precision shade matching aligned with skin tone and eye brightness',
                    'Comfortable 3D digital impression with zero messy trays',
                    'CAD/CAM precision laboratory milling',
                    'Permanent adhesive bonding and occlusal polish',
                ]),
                'faqs_ar' => json_encode([
                    ['q' => 'هل يتغير لون الفينيرز مع القهوة والشاي؟', 'a' => 'عدسات E-Max الخزفية غير مسامية ومقاومة تماماً للتصبغات.'],
                ], JSON_UNESCAPED_UNICODE),
                'faqs_en' => json_encode([
                    ['q' => 'Do porcelain veneers stain from coffee or tea?', 'a' => 'No, glazed E-Max porcelain is non-porous and highly stain-resistant.'],
                ]),
                'lead_doctor_id' => $ammarId,
                'is_featured' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'dental-implants',
                'category' => 'implants',
                'name_ar' => 'زراعة الأسنان الموجهة',
                'name_en' => '3D Guided Dental Implants',
                'short_desc_ar' => 'تعويض دائم للأسنان المفقودة باستخدام أشعة CBCT وزراعات سويسرية وألمانية بضمان مدى الحياة.',
                'short_desc_en' => 'Permanent tooth replacement using 3D CBCT planning and Swiss/German titanium implants with lifetime confidence.',
                'full_desc_ar' => 'نستخدم التخطيط الرقمي ثلاثي الأبعاد لتحديد موضع الزراعة بدقة متناهية بدون شق جراحي كبير وبأقل تورم ممكن، مع إمكانية الزراعة الفورية للحالات المناسبة.',
                'full_desc_en' => 'Using 3D CBCT digital guidance, we place Swiss and German implants with minimally invasive precision, faster healing, and immediate loading options where clinically suitable.',
                'duration_ar' => '٣٠ - ٤٥ دقيقة للزرعة',
                'duration_en' => '30 – 45 Mins per Implant',
                'visits_ar' => '٢ - ٣ زيارات',
                'visits_en' => '2 – 3 Visits',
                'starting_price_egp' => 16500,
                'image_url' => '/images/official/service-implants.jpg',
                'steps_ar' => json_encode([
                    'فحص ثلاثي الأبعاد للعظم بأشعة CBCT',
                    'وضع الزرعة التيتانيوم تحت تخدير موضعي مريح تماماً',
                    'فترة الالتئام العظمي أو التركيب الفوري حسب الحالة',
                    'تركيب التاج الزيركوني المطابق للأسنان الطبيعية',
                ], JSON_UNESCAPED_UNICODE),
                'steps_en' => json_encode([
                    '3D CBCT bone density & nerve mapping',
                    'Painless titanium implant placement under local anesthesia',
                    'Osseointegration or immediate provisional crown',
                    'Final custom-milled zirconia crown placement',
                ]),
                'faqs_ar' => json_encode([
                    ['q' => 'هل عملية زراعة الأسنان مؤلمة؟', 'a' => 'تُجرى تحت تخدير موضعي حديث بدون ألم، ويشعر أغلب المرضى براحة أكبر حتى من خلع ضرس عادي.'],
                ], JSON_UNESCAPED_UNICODE),
                'faqs_en' => json_encode([
                    ['q' => 'Is dental implant surgery painful?', 'a' => 'It is performed comfortably under modern local anesthesia; most patients report less discomfort than a routine extraction.'],
                ]),
                'lead_doctor_id' => $ghassanId,
                'is_featured' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'cosmetic-whitening',
                'category' => 'cosmetic',
                'name_ar' => 'تبييض الأسنان التجميلي بالليزر',
                'name_en' => 'Cosmetic Laser Whitening',
                'short_desc_ar' => 'تفتيح آمن وفوري لدرجة لون الأسنان حتى ٨ درجات في جلسة واحدة بدون حساسية.',
                'short_desc_en' => 'Safe, instant whitening up to 8 shades brighter in a single clinical session with enamel protection.',
                'full_desc_ar' => 'جلسة تبييض احترافية بجهاز Philips Zoom والليزر البارد مع جل حماية اللثة ومضادات الحساسية لتستمتع بابتسامة مشرقة في ٤٥ دقيقة فقط.',
                'full_desc_en' => 'In-office cold-light & laser whitening paired with gingival barrier protection and desensitizing minerals for a radiant smile in just 45 minutes.',
                'duration_ar' => '٤٥ دقيقة',
                'duration_en' => '45 Minutes',
                'visits_ar' => 'زيارة واحدة',
                'visits_en' => '1 Visit',
                'starting_price_egp' => 3500,
                'image_url' => '/images/official/service-hollywood-luxury.jpg',
                'steps_ar' => json_encode([
                    'تنظيف وإزالة الجير وتلميع السطح',
                    'حماية اللثة بطبقة عازلة مخصصة',
                    '٣ دورات تبييض ضوئي آمن على المينا',
                    'تطبيق جل الفلورايد المهدئ لتقليل الحساسية',
                ], JSON_UNESCAPED_UNICODE),
                'steps_en' => json_encode([
                    'Ultrasonic scaling and surface polishing',
                    'Protective gingival barrier application',
                    'Three safe enamel-friendly light-activated cycles',
                    'Soothing fluoride & mineral desensitizing finish',
                ]),
                'faqs_ar' => json_encode([
                    ['q' => 'هل التبييض يضعف مينا الأسنان؟', 'a' => 'لا، نستخدم مواد معتمدة عالمياً متعادلة الحموضة وآمنة تماماً على طبقة المينا.'],
                ], JSON_UNESCAPED_UNICODE),
                'faqs_en' => json_encode([
                    ['q' => 'Does whitening weaken tooth enamel?', 'a' => 'No. We use clinically proven pH-balanced whitening gels that protect enamel integrity.'],
                ]),
                'lead_doctor_id' => $ammarId,
                'is_featured' => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'fixed-removable-restorations',
                'category' => 'restorative',
                'name_ar' => 'التركيبات الثابتة والمتحركة (الزيركون)',
                'name_en' => 'Fixed & Removable Restorations',
                'short_desc_ar' => 'تيجان وجسور زيركون وإيماكس فائقة المتانة والجمال لاستعادة المضغ والمظهر الطبيعي.',
                'short_desc_en' => 'High-strength Zirconia & E-Max crowns and bridges restoring full chewing function and natural aesthetics.',
                'full_desc_ar' => 'نقدم تركيبات زيركون متعددة الطبقات بدون معدن لتفادي خطوط اللثة الداكنة، مع مسح رقمي دقيق يضمن إحكاماً تاماً وراحة فورية.',
                'full_desc_en' => 'Metal-free multi-layered zirconia crowns and precision prosthetics crafted via digital scanning for exact fit and zero dark gum lines.',
                'duration_ar' => '٤ - ٥ أيام',
                'duration_en' => '4 – 5 Days',
                'visits_ar' => '٢ زيارات',
                'visits_en' => '2 Visits',
                'starting_price_egp' => 4200,
                'image_url' => '/images/official/service-restorations.jpg',
                'steps_ar' => json_encode([
                    'تقييم شامل وتصوير رقمي للأسنان',
                    'تحضير دقيق وتركيب تاج مؤقت أنيق',
                    'تصنيع تاج الزيركون بأحدث أجهزة CAD/CAM',
                    'التثبيت النهائي وضمان الراحة التامة في المضغ',
                ], JSON_UNESCAPED_UNICODE),
                'steps_en' => json_encode([
                    'Comprehensive clinical & digital assessment',
                    'Precision preparation with aesthetic temporary crown',
                    'CAD/CAM multi-layered zirconia milling',
                    'Final cementation and bite comfort check',
                ]),
                'faqs_ar' => json_encode([
                    ['q' => 'ما الفرق بين الزيركون والبورسلين العادي؟', 'a' => 'الزيركون خالي تماماً من المعدن، أقوى بكثير، ولا يسبب اسمراراً في حافة اللثة مع الوقت.'],
                ], JSON_UNESCAPED_UNICODE),
                'faqs_en' => json_encode([
                    ['q' => 'Why choose Zirconia over traditional PFM crowns?', 'a' => 'Zirconia is 100% metal-free, stronger, biocompatible, and never creates dark lines along the gums.'],
                ]),
                'lead_doctor_id' => $wessamId,
                'is_featured' => true,
                'sort_order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'endodontics-fillings',
                'category' => 'restorative',
                'name_ar' => 'علاج الجذور والحشوات التجميلية',
                'name_en' => 'Endodontics & Aesthetic Fillings',
                'short_desc_ar' => 'علاج عصب دقيق في جلسة واحدة بأحدث أجهزة الروتاري وحشوات كمبوزيت مطابقة تماماً للون السن.',
                'short_desc_en' => 'Single-visit rotary endodontics and invisible nano-composite fillings engineered for lasting comfort.',
                'full_desc_ar' => 'إنقاذ الأسنان الطبيعية هو أولويتنا؛ نستخدم أجهزة تحديد طول الجذر الإلكترونية والروتاري الميكروسكوبي لإنهاء علاج العصب بدون ألم وبأعلى معايير التعقيم.',
                'full_desc_en' => 'Preserving your natural teeth is our top priority. We combine electronic apex locators, rotary instrumentation, and nano-hybrid composites for painless single-session care.',
                'duration_ar' => '٤٥ - ٦٠ دقيقة',
                'duration_en' => '45 – 60 Minutes',
                'visits_ar' => 'جلسة واحدة غالباً',
                'visits_en' => 'Usually 1 Visit',
                'starting_price_egp' => 1800,
                'image_url' => '/images/official/service-implants.jpg',
                'steps_ar' => json_encode([
                    'أشعة رقمية فورية لتحديد حالة الجذر',
                    'تخدير موضعي مريح وعزل كامل للسن',
                    'تنظيف وتعقيم القنوات بالروتاري الدقيق',
                    'حشو تجميلي مطابق تماماً للون وملمس السن',
                ], JSON_UNESCAPED_UNICODE),
                'steps_en' => json_encode([
                    'Instant digital periapical X-ray diagnosis',
                    'Comfortable anesthesia and rubber-dam isolation',
                    'Precision rotary canal shaping and disinfection',
                    'Seamless shade-matched composite restoration',
                ]),
                'faqs_ar' => json_encode([
                    ['q' => 'هل يمكن إنهاء حشو العصب في جلسة واحدة؟', 'a' => 'نعم، في أغلب الحالات ننهي علاج الجذور بالكامل في جلسة واحدة مريحة بفضل التقنيات الرقمية.'],
                ], JSON_UNESCAPED_UNICODE),
                'faqs_en' => json_encode([
                    ['q' => 'Can root canal treatment be completed in one visit?', 'a' => 'Yes, most cases are completed comfortably in a single session using modern rotary systems.'],
                ]),
                'lead_doctor_id' => $wessamId,
                'is_featured' => true,
                'sort_order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($services as $svc) {
            DB::table('services')->updateOrInsert(['slug' => $svc['slug']], $svc);
        }

        $hollywoodId = DB::table('services')->where('slug', 'hollywood-smile')->value('id');
        $veneersId = DB::table('services')->where('slug', 'dental-veneers')->value('id');
        $implantsId = DB::table('services')->where('slug', 'dental-implants')->value('id');
        $whiteningId = DB::table('services')->where('slug', 'cosmetic-whitening')->value('id');

        // 5. Treatment Packages
        $packages = [
            [
                'slug' => 'hollywood-smile-package',
                'badge_ar' => 'الأكثر طلباً',
                'badge_en' => 'Most Popular',
                'name_ar' => 'باقة ابتسامة هوليوود الكاملة',
                'name_en' => 'Complete Hollywood Smile Package',
                'subtitle_ar' => 'تحوّل كامل لابتسامتك بتصميم رقمي ثلاثي الأبعاد',
                'subtitle_en' => 'Full bespoke smile transformation with 3D Digital Design',
                'price_label_ar' => 'خطة علاج مخصصة • متاح أنظمة سداد مرنة',
                'price_label_en' => 'Tailored Clinical Plan • Flexible Options',
                'starting_price_egp' => 45000,
                'features_ar' => json_encode([
                    'تصميم رقمي ثلاثي الأبعاد + بروفة تجريبية مجانية',
                    'عدسات E-Max سويسرية أصلية مع شهادة ضمان',
                    'تنظيف وتهيئة شاملة للثة قبل التركيب',
                    'متابعة دورية مجانية لمدة عام كامل',
                ], JSON_UNESCAPED_UNICODE),
                'features_en' => json_encode([
                    '3D Digital Smile Design + complimentary live mock-up',
                    'Authentic Swiss E-Max porcelain veneers with warranty',
                    'Comprehensive gum contouring & hygiene prep',
                    '12-month complimentary follow-up & maintenance',
                ]),
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'complete-implant-package',
                'badge_ar' => 'ضمان مدى الحياة',
                'badge_en' => 'Lifetime Confidence',
                'name_ar' => 'باقة الزراعة الكاملة',
                'name_en' => 'Complete Dental Implant Package',
                'subtitle_ar' => 'تعويض ثابت وآمن بأعلى المعايير السويسرية والألمانية',
                'subtitle_en' => 'Permanent Swiss/German implant with 3D CBCT precision',
                'price_label_ar' => 'خطة زراعة دقيقة بعد فحص CBCT',
                'price_label_en' => 'Precision Plan After 3D CBCT Scan',
                'starting_price_egp' => 16500,
                'features_ar' => json_encode([
                    'تخطيط ثلاثي الأبعاد بأشعة CBCT',
                    'زرعة تيتانيوم معتمدة عالمياً',
                    'دعامة وتاج زيركون تجميلي مطابق للأسنان',
                    'متابعة ما بعد الزراعة حتى الالتئام التام',
                ], JSON_UNESCAPED_UNICODE),
                'features_en' => json_encode([
                    '3D CBCT bone assessment & surgical guide planning',
                    'Internationally certified titanium implant',
                    'Custom abutment & natural zirconia crown',
                    'Full post-op follow-up through complete healing',
                ]),
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'family-care-package',
                'badge_ar' => 'عناية شاملة',
                'badge_en' => 'Preventive Care',
                'name_ar' => 'باقة العناية الشاملة والتبييض',
                'name_en' => 'Complete Care & Whitening Package',
                'subtitle_ar' => 'بداية مثالية لصحة وإشراقة أسنانك وأسرتك',
                'subtitle_en' => 'The ideal preventive & brightening refresh for you and your family',
                'price_label_ar' => 'باقة عناية شاملة لجميع أفراد الأسرة',
                'price_label_en' => 'Comprehensive Family Care Privilege',
                'starting_price_egp' => 3800,
                'features_ar' => json_encode([
                    'كشف شامل + خطة علاج مفصلة + أشعة رقمية',
                    'إزالة الجير بالموجات فوق الصوتية وتلميع عميق',
                    'جلسة تبييض تجميلي آمن أو فلورايد وقائي',
                    'خصم ١٥٪ على أي علاج إضافي لأفراد الأسرة',
                ], JSON_UNESCAPED_UNICODE),
                'features_en' => json_encode([
                    'Full clinical exam, digital X-ray & treatment plan',
                    'Ultrasonic scaling & deep stain polishing',
                    'Enamel-safe whitening or preventive fluoride treatment',
                    '15% family privilege on additional treatments',
                ]),
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($packages as $pkg) {
            DB::table('packages')->updateOrInsert(['slug' => $pkg['slug']], $pkg);
        }

        // 6. Before & After Cases
        if (DB::table('before_after_cases')->count() === 0) {
            DB::table('before_after_cases')->insert([
                [
                    'service_id' => $hollywoodId,
                    'doctor_id' => $wessamId,
                    'category' => 'hollywood',
                    'title_ar' => 'تحول ابتسامة كامل بـ ١٦ عدسة E-Max',
                    'title_en' => 'Full Smile Makeover — 16 E-Max Veneers',
                    'summary_ar' => 'تصحيح التصبغات وتفاوت طول الأسنان الأمامية مع الحفاظ الكامل على المظهر الطبيعي للشفاه واللثة.',
                    'summary_en' => 'Corrected deep staining and uneven incisal edges while maintaining natural translucency and lip harmony.',
                    'duration_ar' => '٦ أيام (زيارتان)',
                    'duration_en' => '6 Days (2 Visits)',
                    'before_image_url' => '/images/official/ba-1-before.jpg',
                    'after_image_url' => '/images/official/ba-1-after.jpg',
                    'is_featured' => true,
                    'sort_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'service_id' => $veneersId,
                    'doctor_id' => $ammarId,
                    'category' => 'veneers',
                    'title_ar' => 'إغلاق الفراغات بفينيرز تحفظي بدون برد',
                    'title_en' => 'Diastema Closure with Ultra-Thin Veneers',
                    'summary_ar' => 'إغلاق الفراغات الأمامية وتوحيد درجة اللون بـ ٨ عدسات خزفية فائقة الرقة في فرع الشيخ زايد.',
                    'summary_en' => 'Closed anterior spacing and harmonized tooth shade using 8 ultra-thin ceramic veneers at Sheikh Zayed branch.',
                    'duration_ar' => '٥ أيام',
                    'duration_en' => '5 Days',
                    'before_image_url' => '/images/official/ba-1-before.jpg',
                    'after_image_url' => '/images/official/ba-1-after.jpg',
                    'is_featured' => true,
                    'sort_order' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'service_id' => $implantsId,
                    'doctor_id' => $ghassanId,
                    'category' => 'implants',
                    'title_ar' => 'زراعة فورية وتعويض جمالي بتيجان الزيركون',
                    'title_en' => 'Immediate Implant & Zirconia Aesthetic Restoration',
                    'summary_ar' => 'استعادة الأسنان المفقودة بدقة ثلاثية الأبعاد مع خط لثة طبيعي تماماً ومضغ مريح.',
                    'summary_en' => 'Restored missing teeth with 3D-guided implants achieving seamless gum emergence and full biting confidence.',
                    'duration_ar' => 'زراعة فورية + تركيب نهائي',
                    'duration_en' => 'Immediate Placement + Final Crown',
                    'before_image_url' => '/images/official/ba-1-before.jpg',
                    'after_image_url' => '/images/official/ba-1-after.jpg',
                    'is_featured' => true,
                    'sort_order' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'service_id' => $whiteningId,
                    'doctor_id' => $ammarId,
                    'category' => 'whitening',
                    'title_ar' => 'تفتيح ٦ درجات في جلسة ليزر واحدة',
                    'title_en' => '6-Shade Brightening in One Laser Session',
                    'summary_ar' => 'إزالة تصبغات القهوة واستعادة إشراقة الابتسامة في ٤٥ دقيقة فقط بدون حساسية.',
                    'summary_en' => 'Removed years of coffee staining and restored luminous brightness in a single 45-minute pain-free visit.',
                    'duration_ar' => '٤٥ دقيقة',
                    'duration_en' => '45 Minutes',
                    'before_image_url' => '/images/official/ba-1-before.jpg',
                    'after_image_url' => '/images/official/ba-1-after.jpg',
                    'is_featured' => true,
                    'sort_order' => 4,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        // 7. Authentic Google Reviews (4.8★ rating — all 8 extracted from hayaclinic.com)
        if (DB::table('reviews')->count() === 0) {
            DB::table('reviews')->insert([
                [
                    'patient_name' => 'Elghazi Boushra',
                    'rating' => 5,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'أحسن عيادة فيك يامصر رحت للعيادة وأنا فعلا خايفة ومترددة، لكن بفضل الله وبعده الأخت إسراء وتعاملها الراقي، والدكتور غسان والدكتور عمار وشغلهم الرائع وتبسيطهم للأشياء يخلي الواحد في قمة السعادة، فعلا أسناني صارت أحسن وأجمل وحبيت النتيجة، أنصحكم وبشدة.',
                    'comment_en' => 'The best dental clinic in Egypt! Sister Israa, Dr. Ghassan, and Dr. Ammar made everything effortless with exceptional craftsmanship, spotless hygiene, and amazing results.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'patient_name' => 'Bino Taki',
                    'rating' => 5,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'بصراحة العيادة نظيفة جداً والدكتور غسان شاطر ومحترف، وعنده أسلوب مريح في التعامل. الاستقبال كويس جداً والمواعيد مريحة وملتزمة. الأسعار معقولة مقارنة بالخدمة اللي بتتقدم.',
                    'comment_en' => 'Spotlessly clean clinic and Dr. Ghassan is highly skilled, professional, and reassuring. Welcoming reception and punctual appointments.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'patient_name' => 'Jumah AlQallaf',
                    'rating' => 5,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'بصراحة من أحسن العيادات اللي زرتها، تعاملهم جميل والدكتور إيده خفيفة.',
                    'comment_en' => 'Honestly one of the finest clinics I have ever visited — warm hospitality and an exceptionally gentle doctor.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'patient_name' => 'Qian Yang',
                    'rating' => 5,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'كان الأطباء والممرضات صبورين للغاية وذوي مهارات عالية.',
                    'comment_en' => 'The doctors and nurses were remarkably patient and highly skilled.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'patient_name' => 'suzan rajab',
                    'rating' => 5,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'عيادة على أعلى مستوى، الخدمة مميزة وأعلى جودة والنظافة ممتازة.',
                    'comment_en' => 'Top-tier clinic with distinguished service, highest clinical quality, and immaculate cleanliness.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'patient_name' => 'Ebtesam',
                    'rating' => 5,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'تجربة حلوة، عملت تبييض أسنان والنتيجة مرة حلوة شكراً.',
                    'comment_en' => 'Wonderful experience — I had teeth whitening done and the result was amazing, thank you!',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'patient_name' => 'سمية ياسين',
                    'rating' => 4,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'العيادة نظيفة والتعامل لطيف والدكتور متمكن ويده خفيفة.',
                    'comment_en' => 'Clean clinic, kind staff, and a very capable, gentle doctor.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'patient_name' => 'Marwa Assem',
                    'rating' => 4,
                    'source' => 'Google',
                    'branch_name_ar' => 'تقييم موثّق • Google',
                    'branch_name_en' => 'Verified Google Review',
                    'comment_ar' => 'نظيف واحترافي.',
                    'comment_en' => 'Clean and professional.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        // 8. Sample Appointments & Online X-Ray Consultations for Admin Dashboard Demo
        if (DB::table('appointments')->count() === 0) {
            DB::table('appointments')->insert([
                [
                    'booking_code' => 'HYT-B26-1041',
                    'branch_id' => $zayedId,
                    'service_id' => $hollywoodId,
                    'doctor_id' => $wessamId,
                    'patient_name' => 'سارة محمود المنشاوي',
                    'patient_phone' => '01098765432',
                    'patient_email' => 'sara.m@example.com',
                    'appointment_date' => now()->addDays(2)->toDateString(),
                    'time_slot' => '05:00 PM',
                    'notes' => 'مهتمة بباقة ابتسامة هوليوود وعمل بروفة تجريبية.',
                    'status' => 'confirmed',
                    'admin_notes' => 'تم تأكيد الميعاد عبر الهاتف.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'booking_code' => 'HYT-B26-1042',
                    'branch_id' => $octoberId,
                    'service_id' => $implantsId,
                    'doctor_id' => $ghassanId,
                    'patient_name' => 'كريم طارق عبد الله',
                    'patient_phone' => '01123456789',
                    'patient_email' => null,
                    'appointment_date' => now()->addDays(3)->toDateString(),
                    'time_slot' => '07:00 PM',
                    'notes' => 'استشارة زراعة ضرسين مع أشعة بانوراما جاهزة.',
                    'status' => 'pending',
                    'admin_notes' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        if (DB::table('online_consultations')->count() === 0) {
            DB::table('online_consultations')->insert([
                [
                    'reference_code' => 'HYT-X26-8801',
                    'branch_id' => $zayedId,
                    'service_id' => $veneersId,
                    'patient_name' => 'ندى خالد السعيد',
                    'patient_phone' => '01223344556',
                    'concern_type' => 'فينيرز وتجميل الابتسامة',
                    'patient_notes' => 'عندي فراغ بسيط بين السنتين الأماميتين ومحتاجة أعرف هل ينفع فينيرز بدون برد.',
                    'xray_image_path' => null,
                    'status' => 'plan_ready',
                    'doctor_plan_notes' => 'الحالة ممتازة جداً لفينيرز تحفظي فائق الرقة (٦ عدسات علوية E-Max) بدون برد جائر. ننصح بزيارة تقييم أولية في فرع الشيخ زايد لعمل المسح الرقمي.',
                    'estimated_cost_range' => '33,000 - 38,000 ج.م',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }
}
