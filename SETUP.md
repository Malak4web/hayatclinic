# عيادات حياة لطب الأسنان — Hayat Dental Clinics
**Pure Laravel 11 + Vue 3 + Custom CSS + MySQL** (بدون أي مكتبات UI أو Composer packages إضافية)

---

## 1. المتطلبات (Requirements)
- PHP `^8.2` + Composer
- MySQL `8.0+`
- Node.js `20+` & npm

---

## 2. خطوات التشغيل الكاملة (Laravel + MySQL + Vue 3)

```bash
# 1) تثبيت نواة Laravel فقط (بدون أي مكتبات خارجية)
composer install

# 2) تجهيز ملف البيئة وإعدادات MySQL
cp .env.example .env
php artisan key:generate
```

عدّل بيانات قاعدة البيانات في ملف `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hayat_clinic
DB_USERNAME=root
DB_PASSWORD=
```

ثم نفّذ:
```bash
# 3) إنشاء الجداول وتعبئة بيانات عيادات حياة الحقيقية (الفروع، الأطباء، الخدمات، الباقات، الحالات، التقييمات، وحساب الأدمن)
php artisan migrate --seed

# 4) ربط مجلد رفع صور الأشعة
php artisan storage:link

# 5) تثبيت وبناء واجهة Vue 3 (تم البناء مسبقاً في public/build)
npm install
npm run build

# 6) تشغيل السيرفر
php artisan serve
```

> **بديل مباشر لـ MySQL:** يمكنك أيضاً استيراد ملف [`database/schema.sql`](database/schema.sql) مباشرة من phpMyAdmin أو MySQL Workbench.

---

## 3. معاينة واجهة Vue 3 فوراً بدون PHP (اختياري)
```bash
npm run dev
```
سيفتح الموقع مباشرة على `http://localhost:5173` مع بيانات العيادة الحقيقية للتجربة الفورية.

---

## 4. بيانات دخول لوحة التحكم (`/admin`)
- **الرابط:** `http://127.0.0.1:8000/admin`
- **البريد الإلكتروني:** `admin@hayaclinic.com`
- **كلمة المرور:** `Hayat@2026`
- **كود متابعة جاهز لتجربة الكشف الأونلاين بالأشعة:** `HYT-X26-8801`

---

## 5. خريطة الـ API Endpoints (`/api/v1`)
| Method | Endpoint | الوظيفة |
|---|---|---|
| `GET` | `/api/v1/bootstrap` | جلب بيانات العيادة (الفروع، الأطباء، الخدمات، الباقات، قبل/بعد، التقييمات) |
| `GET` | `/api/v1/appointments/slots` | المواعيد المتاحة حسب الفرع والتاريخ والطبيب (لمنع تضارب الحجوزات) |
| `POST` | `/api/v1/appointments` | إنشاء حجز جديد وإرجاع كود حجز فوري `HYT-B26-XXXX` |
| `GET` | `/api/v1/appointments/track/{code}` | تتبع حالة حجز بالكود |
| `POST` | `/api/v1/consultations` | إرسال طلب كشف أونلاين مجاني + رفع صورة الأشعة + كود متابعة `HYT-X26-XXXX` |
| `GET` | `/api/v1/consultations/track/{code}` | تتبع خطة العلاج المقترحة من الطبيب والتكلفة التقديرية |
| `POST` | `/api/v1/admin/login` | تسجيل دخول الإدارة بنظام Native SHA-256 Token Auth (بدون Sanctum/Passport) |
| `GET` | `/api/v1/admin/overview` | إحصائيات وجداول لوحة التحكم |
| `PATCH` | `/api/v1/admin/appointments/{id}` | تحديث حالة الحجز |
| `PATCH` | `/api/v1/admin/consultations/{id}` | إضافة خطة الطبيب والتكلفة التقديرية لطلب كشف أونلاين |
