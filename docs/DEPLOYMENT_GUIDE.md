# دليل نشر موقع عناني للمراجعة والتدقيق
## Anany Office Deployment Guide

**الإصدار:** 1.1.0  
**آخر تحديث:** يناير 2026  
**المنصة:** Azure Web App

---

## أدلة نشر أخرى

- InfinityFree (Shared Hosting): راجع [INFINITYFREE_DEPLOYMENT_GUIDE_AR.md](INFINITYFREE_DEPLOYMENT_GUIDE_AR.md)

---

## المتطلبات

### متطلبات السيرفر
- PHP >= 8.2
- MySQL 8.0 أو MariaDB 10.6+
- Composer 2.x
- Node.js >= 18 (للـ build فقط)
- Git

### إضافات PHP المطلوبة
```
php-mbstring
php-xml
php-curl
php-mysql
php-zip
php-gd
php-bcmath
```

---

## خطوات النشر

### 1. استنساخ المشروع
```bash
git clone https://github.com/your-repo/anany-office.git
cd anany-office
```

### 2. إعداد ملف البيئة
```bash
cp .env.production.example .env
```

ثم عدّل الملف `.env` بالقيم الصحيحة (ملف `.env.production.example` يحتوي على إعدادات الإنتاج المقترحة):

```env
APP_NAME=Laravel
APP_ENV=production
APP_DEBUG=false
APP_URL=https://anany.eg

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=ananyeg_anany_db
DB_USERNAME=4zqpuXuXxE7NVZM
DB_PASSWORD=YOUR_PASSWORD

ADMIN_SECRET=YourSecureAdminSecret123!
```

### 3. توليد مفتاح التطبيق
```bash
php artisan key:generate
```

### 4. تشغيل سكريبت النشر
```bash
chmod +x deploy.sh
./deploy.sh
```

أو يدوياً:
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=RolesAndPermissionsSeeder --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

### 5. بناء الـ Assets (إذا لزم الأمر)
```bash
npm install
npm run build
```

---

## إعدادات Azure Web App

### متغيرات البيئة في Azure
أضف هذه المتغيرات في Application Settings:

| المتغير | القيمة |
|---------|--------|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | `base64:...` (من php artisan key:generate) |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `your-server.mysql.database.azure.com` |
| `DB_DATABASE` | `anany_office` |
| `DB_USERNAME` | `your_username` |
| `DB_PASSWORD` | `your_password` |
| `ADMIN_SECRET` | `YourSecureSecret123!` |

### Startup Command
```bash
php artisan migrate --force && php artisan db:seed --class=RolesAndPermissionsSeeder --force && php artisan config:cache
```

---

## نظام الصلاحيات

### الأدوار (Roles)
| الدور | الوصف |
|-------|-------|
| `admin` | مدير النظام - وصول كامل للوحة التحكم |
| `user` | مستخدم عادي - تصفح الموقع فقط |

### تسجيل المستخدمين
- **المستخدمين العاديين:** `/register` → يتم توجيههم للصفحة الرئيسية
- **الأدمن:** `/admin-register-secret-2025` → يتطلب المفتاح السري

### المفتاح السري للأدمن
- القيمة الافتراضية: `AnanyAdmin2025!`
- **مهم:** غيّر هذه القيمة في الـ production عبر متغير `ADMIN_SECRET`

---

## الروابط المهمة

| الرابط | الوصف |
|--------|-------|
| `/` | الصفحة الرئيسية |
| `/login` | تسجيل الدخول |
| `/register` | تسجيل مستخدم جديد |
| `/admin-register-secret-2025` | تسجيل أدمن (مخفي) |
| `/admin/dashboard` | لوحة تحكم الأدمن |

---

## استكشاف الأخطاء

### خطأ 500 بعد النشر
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan db:seed --class=RolesAndPermissionsSeeder --force
```

### مشكلة في الصلاحيات
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### خطأ في قاعدة البيانات
```bash
php artisan migrate:status
php artisan migrate --force
```

### مشكلة في الـ Roles
```bash
php artisan db:seed --class=RolesAndPermissionsSeeder --force
php artisan cache:clear
```

---

## الأوامر المفيدة

```bash
# مسح كل الكاش
php artisan optimize:clear

# إعادة بناء الكاش
php artisan optimize

# عرض الروابط
php artisan route:list

# عرض حالة الـ migrations
php artisan migrate:status

# تشغيل الاختبارات
php artisan test
```

---

## قائمة التحقق قبل النشر

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] `APP_KEY` تم توليده
- [ ] قاعدة البيانات متصلة
- [ ] `ADMIN_SECRET` تم تغييره
- [ ] الـ migrations تم تشغيلها
- [ ] الـ RolesAndPermissionsSeeder تم تشغيله
- [ ] `storage:link` تم إنشاؤه
- [ ] صلاحيات المجلدات صحيحة

---

## الدعم

للمساعدة أو الإبلاغ عن مشاكل، تواصل مع فريق التطوير.
