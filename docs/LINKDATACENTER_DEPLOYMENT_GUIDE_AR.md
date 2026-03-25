# دليل رفع موقع عناني على استضافة LinkDatacenter (cPanel Shared Hosting)

هذا الدليل مخصص لاستضافة LinkDatacenter (Shared Hosting) ويغطي أشهر سيناريوهين:

- **الخيار A (الأفضل):** تقدر تغيّر **Document Root** للدومين/الساب دومين إلى مجلد `public` الخاص بـ Laravel.
- **الخيار B (بديل):** لو لازم تستخدم `public_html` كـ Document Root وماينفعش تغييره.

> ملاحظة مهمة جدًا: قبل الرفع احذف ملف `public/hot` (خاص بالتطوير) لأنه لو اترفع للموقع هيخلي الـassets (CSS/JS) تحاول تشتغل من Vite dev server.

---

## 0) المتطلبات

- PHP **8.2+** (ضروري)
- MySQL/MariaDB
- Composer (إما على السيرفر عبر Terminal/SSH، أو محليًا قبل الرفع)
- Node.js **للـ build فقط** (محليًا عادةً)

---

## 1) تجهيز نسخة Production محليًا

على جهازك (قبل الرفع):

1) نزّل الاعتمادات:
- `composer install`
- `npm install`

2) ابنِ ملفات الواجهة:
- `npm run build`

3) **احذف ملف التطوير** (ضروري):
- احذف `public/hot` إن وجد.

4) جهّز ملف البيئة:
- انسخ `.env.production.example` إلى `.env` (على السيرفر)

---

## 2) إنشاء قاعدة بيانات في cPanel

من cPanel:
- افتح **MySQL Databases**
- أنشئ Database + User
- اربط الـUser بالـDatabase مع صلاحيات **ALL PRIVILEGES**

احتفظ بالبيانات:
- DB_HOST (غالبًا `localhost` في shared hosting)
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD

---

## 3) الخيار A (موصى به): Document Root = `.../public`

هذا أفضل حل لأنه يخلي Laravel يشتغل طبيعي بدون أي تعديلات على `index.php`.

### الخطوات

1) ارفع المشروع إلى مجلد خارج `public_html` إن أمكن، مثال:
- `/home/USERNAME/anany-office/`

2) من cPanel > **Domains / Subdomains / Addon Domains**:
- خلي **Document Root** يشير إلى:
  - `/home/USERNAME/anany-office/public`

3) أنشئ `.env` داخل جذر المشروع (`/home/USERNAME/anany-office/.env`) وضع إعدادات الإنتاج:

أهم القيم:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://your-domain.com`
- `DB_*`
- `MAIL_*`
- `ADMIN_SECRET` (غيّره لقيمة قوية)

4) توليد APP_KEY:
- من Terminal/SSH داخل cPanel (إن متاح):
  - `php artisan key:generate`

5) تثبيت الاعتمادات (لو تقدر تشغّل Composer على السيرفر):
- `composer install --no-dev --optimize-autoloader`

6) تشغيل migrations + seed:
- `php artisan migrate --force`
- `php artisan db:seed --class=RolesAndPermissionsSeeder --force`

7) ربط storage:
- `php artisan storage:link`

8) كاش الإنتاج:
- `php artisan optimize:clear`
- `php artisan config:cache`
- `php artisan route:cache`
- `php artisan view:cache`

---

## 4) الخيار B: لازم `public_html` (بدون تغيير Document Root)

لو الاستضافة بتجبرك إن Document Root هو `public_html`:

### الهيكل المقترح

- حط Laravel كامل في فولدر مثل:
  - `/home/USERNAME/laravel/`
- وانسخ محتوى `public/` إلى:
  - `/home/USERNAME/public_html/`

### تعديل `public_html/index.php`

بعد النسخ، افتح `public_html/index.php` وعدّل المسارات بحيث تشير لمكان Laravel الحقيقي.

مثال لو Laravel موجود في `/home/USERNAME/laravel`:

- غيّر:
  - `__DIR__.'/../storage/...` إلى `__DIR__.'/../laravel/storage/...`
  - `__DIR__.'/../vendor/autoload.php'` إلى `__DIR__.'/../laravel/vendor/autoload.php'`
  - `__DIR__.'/../bootstrap/app.php'` إلى `__DIR__.'/../laravel/bootstrap/app.php'`

> مهم: ملف `.env` لازم يبقى داخل `/home/USERNAME/laravel/.env` (مش داخل public_html).

وباقي الخطوات (composer/migrate/seed/storage:link/optimize) نفس الخيار A.

---

## 5) صلاحيات الملفات (Permissions)

لو عندك Terminal/SSH:
- `chmod -R 775 storage bootstrap/cache`

ولو مفيش Terminal:
- من File Manager تأكد إن `storage/` و `bootstrap/cache/` قابلين للكتابة.

---

## 6) Cron (اختياري لكن موصى به)

لو بتستخدم Scheduler:
- من cPanel > Cron Jobs
- أضف كل دقيقة:
  - `* * * * * /usr/bin/php /home/USERNAME/anany-office/artisan schedule:run >> /dev/null 2>&1`

(عدّل المسار حسب مكان المشروع)

---

## 7) Checklist سريعة قبل ما تقول “اشتغل”

- `public/hot` **مش موجود** على السيرفر
- `APP_DEBUG=false`
- `APP_URL` صحيح (https)
- قاعدة البيانات شغالة + migrations اتنفذت
- `storage` و `bootstrap/cache` writable
- `composer install --no-dev` اتعمل (بطريقة أو بأخرى)

---

## أسئلة سريعة عشان أحددلك الطريقة الأنسب

1) هل في cPanel عندك **Terminal/SSH**؟
2) هل تقدر تغيّر **Document Root** للدومين/الساب دومين؟
3) هترفع على دومين أساسي ولا ساب دومين (مثلاً `anany.eg`)؟
