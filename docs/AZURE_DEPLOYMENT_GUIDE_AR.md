# دليل نشر تطبيق Laravel على Microsoft Azure

هذا التقرير يشرح الخطوات التفصيلية لرفع موقعك (Anani Office) على استضافة Microsoft Azure باستخدام خدمة **Azure App Service** (الخيار الأفضل والأسهل لـ Laravel).

## المتطلبات الأساسية (Prerequisites)
1.  حساب Microsoft Azure مفعل.
2.  الكود الخاص بالموقع جاهز (وهو ما قمنا به بالفعل).
3.  حساب GitHub (يفضل رفع الكود عليه لسهولة الربط).

---

## الخطوات (Step-by-Step Guide)

### 1. إنشاء قاعدة البيانات (Create Database)
نبدأ بقاعدة البيانات لأننا سنحتاج بيانات الاتصال الخاصة بها لاحقاً.
1.  ادخل على [Azure Portal](https://portal.azure.com).
2.  ابحث عن **"Azure Database for MySQL"**.
3.  اختر **Flexible Server** (هو الخيار الأحدث والأوفر).
4.  املأ البيانات:
    - **Resource Group**: أنشئ واحدة جديدة باسم `anany-rg`.
    - **Server name**: اسم فريد (مثلاً `anany-db-server`).
    - **Region**: اختر أقرب منطقة لجمهورك (مثلاً `North Europe` أو `UAE North`).
    - **MySQL version**: 8.0 (أو 5.7 حسب المتاح، 8.0 أفضل).
    - **Authentication**: اختر "MySQL authentication only" وحدد اسم مستخدم وكلمة مرور (احتفظ بهم جيداً!).
5.  في تبويب **Networking**:
    - تأكد من تفعيل "Allow public access from any Azure service" (هذا مهم جداً لكي يرى الموقع قاعدة البيانات).
    - أضف IP جهازك الحالي (Add current client IP address) لتتمكن من الاتصال بقاعدة البيانات من جهازك لرفع الجداول.

### 2. إنشاء خادم التطبيق (Create Web App)
1.  ابحث في Azure Portal عن **"App Services"**.
2.  اضغط **Create** -> **Web App**.
3.  املأ البيانات:
    - **Resource Group**: اختر نفس المجموعة `anany-rg`.
    - **Name**: اسم الموقع (مثلاً `anany-office`). سيكون الرابط `anany-office.azurewebsites.net`.
    - **Publish**: Code.
    - **Runtime stack**: **PHP 8.2** (أو 8.3).
    - **Operating System**: **Linux** (أفضل وأسرع للـ PHP من Windows).
    - **Region**: نفس منطقة قاعدة البيانات.
    - **Pricing Plan**: ابدأ بخطة **Basic (B1)** للتجربة، أو **Standard (S1)** للإنتاج (Production). لا تستخدم Free (F1) لأنها لا تدعم الـ SSL المخصص ولا الـ Always On بشكل جيد.
4.  اضغط **Review + create** ثم **Create**.

### 3. ربط الكود (Deployment)
أسهل طريقة هي ربط الـ Github Repository:
1.  ادخل على الـ Web App الذي أنشأته.
2.  من القائمة الجانبية اختر **Deployment Center**.
3.  في **Source** اختر **GitHub**.
4.  سجل دخول بحساب GitHub واختر الـ Repository والـ Branch الخاص بالمشروع.
5.  اضغط **Save**. سيبدأ Azure تلقائياً بعمل Build و Deploy للكود.

### 4. إعدادات البيئة (Configuration / .env)
هذه أهم خطوة. لا نرفع ملف `.env`، بل نضع القيم في إعدادات Azure:
1.  من القائمة الجانبية في Web App، اختر **Configuration** (أو Environment Variables).
2.  أضف المتغيرات التالية (New Application Setting):
    - `APP_NAME`: `Anany Office`
    - `APP_ENV`: `production`
    - `APP_KEY`: (انسخ الـ Key من ملف `.env` المحلي لديك)
    - `APP_DEBUG`: `false`
    - `APP_URL`: `https://[your-app-name].azurewebsites.net`
    - `DB_CONNECTION`: `mysql`
    - `DB_HOST`: الرابط الخاص بسيرفر الداتابيز الذي أنشأته (مثلاً `anany-db-server.mysql.database.azure.com`).
    - `DB_PORT`: `3306`
    - `DB_DATABASE`: (اسم الداتابيز التي ستنشئها، مثلاً `anany_db`)
    - `DB_USERNAME`: اسم المستخدم الذي اخترته للداتابيز.
    - `DB_PASSWORD`: كلمة المرور للداتابيز.
    - **إعدادات أخرى**: لا تنس إعدادات البريد (`MAIL_...`) إذا كنت تستخدمها.

### 5. إعداد قاعدة البيانات والملفات (Final Setup)
بعد أن ينتهي الـ Deployment، نحتاج لتشغيل أوامر Laravel.
1.  من القائمة الجانبية، اختر **SSH**.
2.  ستفتح شاشة سوداء (Terminal) داخل السيرفر.
3.  نفذ الأوامر التالية بالترتيب:
    ```bash
    # الانتقال لمجلد الموقع (غالباً تكون فيه تلقائياً)
    cd /home/site/wwwroot
    
    # 1. تثبيت الجداول في الداتابيز
    php artisan migrate --force
    
    # 2. ربط مجلد التخزين (للصور والملفات)
    php artisan storage:link
    
    # 3. تحسين الأداء (Caching)
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```

### 6. التحقق (Verification)
- افتح رابط الموقع: `https://[your-app-name].azurewebsites.net`
- جرب تصفح الصفحات.
- جرب الدخول للوحة التحكم.

---

## ملاحظات هامة (Important Notes)
- **Web Server**: يستخدم Azure Linux مع PHP سيرفر Nginx افتراضياً. تأكد أن ملف `.htaccess` (الخاص بـ Apache) لن يعمل، لكن Azure يضبط Nginx تلقائياً ليعمل مع Laravel إذا كان ملف `index.php` داخل `public`.
- **Startup Command**: إذا واجهت مشاكل في تشغيل الموقع، اذهب إلى:
  **Settings** -> **Configuration** -> **General Settings** -> **Startup Command**
  وضع الأمر التالي:
  ```bash
  cp /home/site/wwwroot/public/index.php /home/site/wwwroot/index.php
  ```
  (غالباً لا تحتاجه مع النسخ الحديثة من Azure لأنه يكتشف Laravel تلقائياً).
