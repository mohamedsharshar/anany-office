# مكتب عناني للتدقيق والمراجعة | Anany Audit & Assurance Office

<p align="center">
  <strong>مؤسسة مهنية متكاملة للتدقيق والاستشارات المالية</strong>
</p>

<p align="center">
  <a href="#الخدمات">الخدمات</a> •
  <a href="#التقنيات">التقنيات</a> •
  <a href="#التثبيت">التثبيت</a> •
  <a href="#api">API</a>
</p>

---

## نبذة عن المشروع

موقع إلكتروني متكامل لمكتب عناني للتدقيق والمراجعة، يقدم خدمات التدقيق، الضرائب، الاستشارات المالية، الامتثال، الحوكمة، التحكيم، ونظم الجودة وفقًا للمعايير الدولية للمراجعة (ISA) والمعايير المصرية.

## الخدمات

### الخدمات الرئيسية
- **التدقيق والمراجعة** - مراجعة القوائم المالية، المراجعة الداخلية، فحص الضوابط
- **الضرائب** - الإقرارات الضريبية، الفحص الضريبي، لجان الطعن، الفاتورة الإلكترونية
- **تأسيس الشركات** - التأسيس، الدمج والاستحواذ، إعادة الهيكلة
- **الاستشارات المالية** - دراسات الجدوى، التقييم المالي، التحليل المالي
- **التحكيم والخدمات القانونية** - التحكيم التجاري، تسوية المنازعات
- **الخدمات المتقدمة** - الحوكمة، إدارة المخاطر، التسعير التحويلي، IFRS

### القطاعات المخدومة
الصناعة • التجارة • الصحة • التعليم • التكنولوجيا • المقاولات • اللوجستيات • الشركات الناشئة

## التقنيات

| Backend | Frontend | Database |
|---------|----------|----------|
| Laravel 12 | Alpine.js | SQLite/MySQL |
| PHP 8.2+ | Tailwind CSS 3 | Meilisearch |
| Sanctum | Vite 7 | Redis (optional) |

### الحزم الرئيسية
- `spatie/laravel-permission` - إدارة الصلاحيات والأدوار
- `spatie/laravel-translatable` - دعم تعدد اللغات (عربي/إنجليزي)
- `laravel/scout` + `meilisearch` - البحث المتقدم
- `intervention/image` - معالجة الصور
- `laravel/socialite` - تسجيل الدخول الاجتماعي

## التثبيت

### المتطلبات
- PHP >= 8.2
- Composer
- Node.js >= 18
- SQLite أو MySQL

### خطوات التثبيت

```bash
# استنساخ المشروع
git clone <repository-url>
cd anany-office

# تثبيت التبعيات
composer install
npm install

# إعداد البيئة
cp .env.example .env
php artisan key:generate

# إعداد قاعدة البيانات
php artisan migrate --seed

# بناء الأصول
npm run build

# تشغيل السيرفر
php artisan serve
```

### التشغيل للتطوير

```bash
composer dev
```
يشغل: السيرفر + Queue + Logs + Vite في نفس الوقت

## API

### Frontend API (بدون مصادقة)

| Endpoint | الوصف |
|----------|-------|
| `GET /api/frontend/home` | جميع بيانات الصفحة الرئيسية |
| `GET /api/frontend/home/hero` | قسم Hero |
| `GET /api/frontend/home/about` | معلومات المكتب |
| `GET /api/frontend/home/services` | الخدمات المميزة |
| `GET /api/frontend/home/industries` | القطاعات |
| `GET /api/frontend/home/achievements` | الإنجازات |
| `GET /api/frontend/home/statistics` | الإحصائيات |

### Admin API (تتطلب مصادقة Sanctum)

```
POST   /api/admin/login
POST   /api/admin/logout
GET    /api/admin/user

# CRUD Resources
/api/admin/services
/api/admin/industries
/api/admin/achievements
/api/admin/articles
/api/admin/faqs
/api/admin/investment-opportunities
/api/admin/team-members
/api/admin/iso-standards
/api/admin/settings
```

📖 للتفاصيل الكاملة راجع [API_DOCS.md](API_DOCS.md)

## هيكل المشروع

```
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # لوحة التحكم
│   │   ├── Api/            # API Controllers
│   │   └── Frontend/       # الواجهة الأمامية
│   ├── Models/             # النماذج (Service, Article, FAQ, etc.)
│   ├── Services/           # Business Logic
│   └── Repositories/       # Data Access Layer
├── resources/
│   └── views/              # Blade Templates
├── routes/
│   ├── web.php             # Web Routes
│   └── api.php             # API Routes
└── lang/                   # ملفات الترجمة (ar/en)
```

## الميزات

- ✅ دعم اللغة العربية والإنجليزية (RTL/LTR)
- ✅ لوحة تحكم إدارية كاملة
- ✅ نظام صلاحيات متقدم
- ✅ RESTful API
- ✅ بحث متقدم مع Meilisearch
- ✅ نظام رسائل وتواصل
- ✅ إدارة المحتوى (مقالات، أسئلة شائعة، إنجازات)
- ✅ نظام طلب عروض الأسعار
- ✅ فرص استثمارية
- ✅ مركز معرفي
- ✅ تدريب ISO

## الأوامر المفيدة

```bash
# تشغيل الاختبارات
composer test

# تنسيق الكود
./vendor/bin/pint

# مسح الكاش
php artisan optimize:clear
```

## الترخيص

هذا المشروع خاص بمكتب عناني للتدقيق والمراجعة.

---

<p align="center">
  <sub>Built with ❤️ using Laravel</sub>
</p>
