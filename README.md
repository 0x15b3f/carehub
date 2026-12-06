# CareHub — Laravel 12 + Blade + قاعدة بيانات V7.7

تحويل صفحات CareHub V7.7 (36 صفحة HTML) إلى مشروع Laravel 12 كامل، بنفس التصميم العربي RTL،
مع ربط قاعدة البيانات على مخططك `CAREHUB_V7_7_DATABASE.sql`، وباك إند لتسجيل الدخول وإنشاء الحساب فقط.

## المتطلبات

- PHP 8.2 أو أحدث مع الإضافات: mbstring، openssl، pdo_mysql، fileinfo، tokenizer، xml، ctype، json
- Composer 2
- MySQL 8.0+ أو MariaDB 10.6+

## التشغيل خطوة بخطوة

```bash
# 1) تثبيت الحزم
composer install

# 2) ملف البيئة ومفتاح التطبيق
cp .env.example .env
php artisan key:generate

# 3) عدّل بيانات قاعدة البيانات في .env
#    DB_DATABASE=carehub_db_v77  DB_USERNAME=...  DB_PASSWORD=...

# 4) إنشاء الجداول + بيانات تجريبية
php artisan migrate --seed

# 5) التشغيل
php artisan serve
# ثم افتح http://127.0.0.1:8000
```

### لو عايز تستورد ملف SQL بتاعك بدل migrate

مش لازم تعمل الاتنين. اختَر واحد:

- **الطريقة الأولى (المفضّلة):** `php artisan migrate --seed` — الملف
  `database/migrations/2026_12_06_000001_create_carehub_v77_schema.php` فيه نفس الجداول والأعمدة
  والفهارس والعلاقات اللي في ملفك، والـ seeder بيملأ بيانات تجريبية.
- **الطريقة الثانية:** استورد `CAREHUB_V7_7_DATABASE.sql` في MySQL كما هو، وبعدها شغّل
  `php artisan db:seed` فقط (من غير migrate). لو عملت كده هتلاقي الداتابيز فيها جدول
  `service_catalog` بصفوفه الأربعة، والـ seeder بيضيف الحسابات والبيانات التجريبية.

> ملاحظة: ملف SQL بتاعك بينشئ الداتابيز باسم `carehub_db_v77`، فخلي `DB_DATABASE` في `.env`
> نفس الاسم.

## حسابات جاهزة بعد `migrate --seed`

| النوع | البريد | كلمة المرور | الحالة |
|---|---|---|---|
| إدارة | admin@carehub.local | CareHub@2026 | نشط |
| عميل | sara@carehub.local | CareHub@2026 | نشط |
| عميل | mohamed@carehub.local | CareHub@2026 | نشط |
| مقدم خدمة | amal@carehub.local | CareHub@2026 | معتمد |
| مقدم خدمة | karim@carehub.local | CareHub@2026 | **قيد المراجعة** (مش بيدخل) |
| معمل | alnour-lab@carehub.local | CareHub@2026 | معتمد |
| صيدلية | ezaby@carehub.local | CareHub@2026 | معتمد |
| صيدلية | rahma-ph@carehub.local | CareHub@2026 | **قيد المراجعة** |

**غيّر كلمات المرور دي قبل أي استخدام حقيقي.**

## الروابط

- `/` صفحة البداية (index.html)
- `/login` و `/register`
- `/pages/home`، `/pages/services`، `/pages/providers`، … إلخ (بدل `pages/home.html`)
- روابط `*.html` القديمة بتتحول تلقائيًا للروابط الجديدة (redirect 301)

## اللي شغّال فعليًا في الباك إند

1. **إنشاء حساب** لأربعة أنواع: عميل، مقدم خدمة، معمل، صيدلية — مع التحقق:
   - رقم مصري 11 رقم يبدأ بـ 010/011/012/015
   - الاسم اسمين على الأقل
   - كلمة مرور 6 أحرف على الأقل + تأكيد
   - البريد مطلوب وفريد وهو معرف الدخول
   - بيانات إضافية حسب النوع (الملف المهني والصورة للمقدم، اسم وعنوان وسعر المعمل، اسم وعنوان الصيدلية)
2. **تسجيل الدخول** بالبريد وكلمة المرور مع اختيار نوع الحساب، جلسة Laravel (`web` guard)،
   وتحديد الصفحة الرئيسية حسب الدور. لو نوع الحساب المختار مش مطابق للحساب → رسالة واضحة.
3. **اعتماد الحسابات:** مقدم الخدمة والمعمل والصيدلية بيتسجلوا بحالة `pending` **ومش بيدخلوا**
   قبل ما الإدارة تعتمدهم. الاعتماد من `/pages/admin-users` (زر اعتماد/رفض/إيقاف)،
   وبيتبعت إشعار للمستخدم في جدول `notifications`.
4. **قراءة البيانات من قاعدة البيانات** في كل الصفحات اللي كانت بتقرأ من localStorage:
   مقدمي الخدمات، المعامل، الطلبات، حجوزات التحاليل، النتائج، طلبات الأدوية، الشكاوى،
   الإشعارات، المفضلة، إحصائيات كل لوحة، وإدارة المستخدمين والخدمات والطلبات والتقارير.

## اللي لسه فرونت إند فقط (مش بيتحفظ في الداتابيز)

- إرسال طلب خدمة أو اختيار مقدم خدمة
- حجز تحليل أو إصدار نتيجة من المعمل
- طلب دواء أو تحديث حالته من الصيدلية
- الطلبات العاجلة (emergency) ومتابعتها
- تسجيل شكوى أو الرد عليها
- تقييم طلب مكتمل
- إضافة/تعديل خدمة من لوحة الإدارة
- تعديل الملف الشخصي
- نموذج «تواصل معنا»

النماذج دي ظاهرة بنفس التصميم لكن الإرسال متوقف، وبتظهر رسالة توضيحية عند الضغط.
كل الجداول اللي تخصها موجودة في المخطط وجاهزة لما نضيف الباك إند بتاعها.

## ملاحظات تقنية

- **أسماء الأعمدة زي ما هي:** `public_id`, `full_name`, `password_hash`, `role`, `status`,
  `governorate`, `city`, `area`, `photo_path` … مفيش أي إعادة تسمية.
- **كلمة المرور:** متخزنة في `password_hash` بـ `Hash::make` (bcrypt)، و`User::getAuthPassword()`
  بيرجّعها لـ Laravel، فمفيش عمود `password` إضافي.
- **`remember_token` مش موجود** في مخططك، فالدخول من غير "تذكرني".
- **حقل `city`:** فورم التسجيل فيه محافظة + منطقة، فبيتخزن المحافظة في `governorate`
  والمنطقة في `area`، و`city` بياخد القيمة الافتراضية من المخطط (`المنصورة`).
  لو عايز خانة مدينة منفصلة في الفورم، قوللي وأضيفها.
- **صورة مقدم الخدمة** بتتخزن خارج المجلد العام (`storage/app/private/provider-photos`)
  وبتتقدّم عبر `/provider-photo/{public_id}` وبتظهر بعد اعتماد الحساب فقط — زي ما مكتوب في ملاحظات ملف SQL بتاعك.
- **الجلسات والكاش** على `file` مش `database`، علشان الداتابيز تفضل فيها جداولك الـ18 بس.
- **التحقق بالعربي:** `lang/ar/validation.php`، والـ locale الافتراضي `ar`.
- **حد المحاولات:** 5 محاولات دخول خاطئة للبريد نفسه في الدقيقة، و30 طلب دخول/تسجيل من نفس الـ IP في الدقيقة.

## هيكل مهم

```
app/Http/Controllers/PageController.php      كل الصفحات + قراءة البيانات
app/Http/Controllers/Auth/LoginController.php
app/Http/Controllers/Auth/RegisterController.php
app/Http/Controllers/AdminUserStatusController.php
app/Http/Middleware/EnsureUserRole.php
app/Models/                                 18 موديل على جداول المخطط
config/carehub.php                          روابط التنقل وبيانات الصفحات
database/migrations/                        مخطط V7.7 كامل
database/seeders/DatabaseSeeder.php         بيانات تجريبية
public/assets/style.css                     نفس ملف التصميم بتاعك
public/assets/carehub-ui.js                 سلوك الواجهة فقط (قائمة الموبايل، الجداول، البحث)
resources/views/pages/                      33 صفحة Blade
resources/views/auth/                       login + register
```
