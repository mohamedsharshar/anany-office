# دليل رفع موقع عناني على استضافة InfinityFree (Shared Hosting)

هذا الدليل مخصص لاستضافة **InfinityFree** (Shared Hosting) ويركز على أهم قيودها الشائعة:

- غالبًا **لا يوجد SSH/Terminal** لتشغيل أوامر `php artisan` أو `composer` على السيرفر.
- الـ **Document Root** يكون عادة داخل مجلد الدومين مثل `htdocs` (وأحيانًا يشار له بـ `public_html`).

> ملاحظة مهمة جدًا: قبل الرفع احذف ملف `public/hot` (خاص بالتطوير) لأنه لو اترفع للموقع هيخلي الـassets (CSS/JS) تحاول تشتغل من Vite dev server.

---

## 0) المتطلبات

- PHP **8.2+** (حاول اختيار 8.2 من إعدادات الموقع إن كانت متاحة)
- MySQL/MariaDB + phpMyAdmin (متوفرين في InfinityFree)
- Composer + Node.js **محليًا** (على جهازك فقط)

---

## 1) تجهيز نسخة Production محليًا (مهم جدًا)

على جهازك (قبل الرفع):

1) تثبيت الاعتمادات:
- `composer install`
- `npm install`

2) بناء ملفات الواجهة:
- `npm run build`

3) تجهيز Composer للإنتاج (لتقليل الحجم وتحسين الأداء):
- `composer install --no-dev --optimize-autoloader`

4) حذف ملف التطوير (ضروري):
- احذف `public/hot` إن وجد.

5) توليد `APP_KEY` **محليًا** واحتفظ به:
- شغّل: `php artisan key:generate`
- أو: `php artisan key:generate --show` (لو مدعومة عندك)

> الفكرة: بما إن InfinityFree غالبًا مفيهاش SSH، لازم تكون مجهز كل حاجة محليًا قبل الرفع.

---

## 2) إنشاء قاعدة بيانات على InfinityFree

من لوحة InfinityFree:

1) افتح **MySQL Databases**
2) أنشئ Database + User
3) سجّل بيانات الاتصال اللي بيعرضها لك InfinityFree، وغالبًا ستكون مثل:
- `DB_HOST`: قيمة مثل `sqlXXX.epizy.com` (مش `localhost` غالبًا)
- `DB_DATABASE`: اسم قاعدة البيانات
- `DB_USERNAME`: اسم المستخدم
- `DB_PASSWORD`: كلمة المرور

---

## 3) تجهيز ملف البيئة (.env) للإنتاج

1) أنشئ ملف `.env` للإنتاج (من خلال نسخ مثال الإنتاج إن موجود عندك):
- انسخ `.env.production.example` إلى `.env`

2) عدّل أهم القيم (مثال):

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=sqlXXX.epizy.com
DB_PORT=3306
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_pass

# اختياري (أنسب لاستضافة مشتركة)
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# مهم: غيّر السر
ADMIN_SECRET=YourStrongSecretHere
```

3) تأكد إن `APP_KEY` موجود في `.env` قبل الرفع.

---

## 4) اختيار طريقة الرفع (Document Root)

InfinityFree عادةً بيجبرك تستخدم مجلد الدومين:
- `.../htdocs` (أو `public_html` في بعض الشروحات)

لذلك عندك سيناريوهين:

### الخيار A (إن كان متاح): Document Root = مجلد `public`

لو InfinityFree سمحت بتغيير Document Root للدومين/الساب دومين إلى `public` الخاص بـ Laravel، فهذا أفضل حل لأنه بدون أي تعديلات على `index.php`.

- ارفع المشروع بالكامل إلى مجلد مشروع واحد.
- اجعل Document Root يشير إلى `PROJECT_ROOT/public`.

> ملاحظة: هذا الخيار غالبًا غير متاح في InfinityFree، لذلك غالبًا ستستخدم الخيار B.

---

### الخيار B (الأكثر شيوعًا): لازم تستخدم `htdocs`/`public_html`

#### 4.1) الهيكل المقترح

- ارفع Laravel كامل (كل ملفات المشروع) داخل مجلد خارج `htdocs` إن أمكن، أو في مجلد بجانب `htdocs` داخل نفس مساحة الدومين.
- وانسخ محتوى `public/` فقط إلى `htdocs/`.

مثال منطقي (تقدر تغير الأسماء):

- `your-domain/laravel/`  ← هنا كل Laravel (app, vendor, bootstrap, storage, ...)
- `your-domain/htdocs/`   ← هنا محتوى `public/` فقط (index.php, .htaccess, build, ...)

#### 4.2) تعديل `index.php` داخل `htdocs`

بعد ما تنسخ محتوى `public/` إلى `htdocs/`:

1) افتح `htdocs/index.php`
2) عدّل المسارات عشان تشير لمجلد Laravel الحقيقي.

مثال: لو Laravel موجود في `../laravel` بالنسبة لـ `htdocs`:

- `__DIR__.'/../storage/...` يصبح `__DIR__.'/../laravel/storage/...`
- `__DIR__.'/../vendor/autoload.php'` يصبح `__DIR__.'/../laravel/vendor/autoload.php'`
- `__DIR__.'/../bootstrap/app.php'` يصبح `__DIR__.'/../laravel/bootstrap/app.php'`

> مهم: ملف `.env` لازم يبقى داخل مجلد Laravel الحقيقي (`laravel/.env`) وليس داخل `htdocs`.

---

## 5) تشغيل الـ migrations / seed بدون SSH (بدائل عملية)

لأن InfinityFree غالبًا لا توفر Terminal:

### البديل 1 (موصى به): تجهيز قاعدة البيانات محليًا ثم Export/Import

1) شغّل محليًا:
- `php artisan migrate`
- `php artisan db:seed --class=RolesAndPermissionsSeeder`

2) اعمل **Export** لقاعدة البيانات كملف `.sql` من phpMyAdmin المحلي أو أداة إدارة DB.
3) من لوحة InfinityFree افتح phpMyAdmin واعمل **Import** للملف `.sql`.

### البديل 2: رفع قاعدة بيانات فارغة ثم Import فقط

لو عندك نسخة DB جاهزة (مثلاً من staging) استخدم Import مباشرة.

---

## 6) ملفات التخزين (storage) وظهور الصور

في Laravel عادةً نحتاج:
- `php artisan storage:link`

لو مفيش SSH:
- جرّب إنشاء رابط `storage` من File Manager إن كانت الاستضافة تسمح بالـ symlink.
- لو symlink غير مدعوم، قد تحتاج لاختيار حل بديل حسب طبيعة رفع الصور عندك (مثلاً حفظ الملفات داخل `public/` مباشرة أو ضبط Disk). هذا يعتمد على طريقة الرفع المستخدمة في لوحة الإدارة.

---

## 7) الصلاحيات (Permissions)

من File Manager تأكد إن المجلدات التالية **قابلة للكتابة**:
- `storage/`
- `bootstrap/cache/`

لو ظهر خطأ 500 أو Errors عن عدم القدرة على الكتابة، راجع صلاحياتهم من لوحة الملفات.

---

## 8) Checklist قبل ما تقول “اشتغل”

- `public/hot` **مش موجود** على السيرفر
- `APP_DEBUG=false`
- `APP_URL` صحيح (يفضل https)
- بيانات قاعدة البيانات صحيحة (`DB_HOST/DB_*` من InfinityFree)
- `.env` موجود **خارج** `htdocs` (في مجلد Laravel)
- `storage/` و `bootstrap/cache/` writable
- قاعدة البيانات Imported أو جاهزة (migrate/seed معمولين بطريقتك)

---

## 9) استكشاف الأخطاء (Troubleshooting)

- **خطأ 500**: راجع ملف اللوج:
  - `storage/logs/laravel.log`
- **CSS/JS مش ظاهر**: تأكد إن:
  - `npm run build` اتعمل محليًا
  - محتوى `public/build` اتنقل إلى `htdocs/build`
  - `public/hot` مش موجود
- **Database error**: راجع قيم `DB_HOST` (غالبًا ليست `localhost` في InfinityFree)
