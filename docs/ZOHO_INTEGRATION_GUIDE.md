# دليل التكامل مع Zoho Sites و Zoho CRM
## مكتب عناني - Anany Office

---

## 📋 ملخص تنفيذي

### معلومات المشروع الحالي
| البند | التفاصيل |
|-------|----------|
| **نوع المشروع** | تطبيق Laravel 12 ديناميكي |
| **لغة البرمجة** | PHP 8.2+ |
| **قاعدة البيانات** | MySQL |
| **الاستضافة الحالية** | Microsoft Azure App Service |
| **الرابط الحالي** | https://ananywebapp-hwducydddteydcg5.westus3-01.azurewebsites.net/ |
| **حالة الموقع** | ✅ يعمل بشكل كامل |

### محتويات الموقع
- صفحة رئيسية شاملة
- صفحات الخدمات (المراجعة، الضرائب، الشركات، الاستشارات)
- صفحة من نحن
- صفحة القطاعات
- صفحة الإنجازات
- صفحة الفرص الاستثمارية
- المركز المعرفي (مقالات)
- صفحة الأسئلة الشائعة
- صفحة تواصل معنا
- نظام تسجيل الدخول وإنشاء حساب
- لوحة تحكم للإدارة
- دعم اللغتين (عربي/إنجليزي)

---

## ⚠️ الحقيقة المهمة: هل يمكن رفع الموقع على Zoho Sites؟

### الإجابة المختصرة: **لا، ليس بشكل مباشر**

### السبب:
| Zoho Sites | موقعك (Laravel) |
|------------|-----------------|
| منصة لبناء مواقع **ثابتة** (Static) | تطبيق **ديناميكي** يحتاج PHP + MySQL |
| لا تدعم PHP أو أي لغة Backend | يعتمد كلياً على PHP Laravel |
| لا تدعم قواعد البيانات | يحتاج MySQL لتخزين البيانات |
| مناسبة للمواقع البسيطة | موقع متكامل مع نظام إدارة محتوى |

### Zoho Sites مصممة لـ:
- ✅ مواقع تعريفية بسيطة (HTML/CSS/JS)
- ✅ صفحات هبوط (Landing Pages)
- ✅ مواقع شركات صغيرة ثابتة
- ❌ تطبيقات ويب ديناميكية
- ❌ مواقع تحتاج قاعدة بيانات
- ❌ مشاريع Laravel/PHP/Node.js

---

## 🔄 الخيارات المتاحة

### الخيار 1: إبقاء الموقع على Azure + التكامل مع Zoho CRM ⭐ (مُوصى به)
**الفكرة:** الموقع يبقى على Azure، ونربطه مع Zoho CRM لإرسال بيانات العملاء تلقائياً.

**المميزات:**
- ✅ لا حاجة لإعادة بناء الموقع
- ✅ الموقع يعمل بكامل إمكانياته
- ✅ تكامل احترافي مع Zoho CRM
- ✅ أفضل أداء وأمان

**الخطوات:** (مشروحة بالتفصيل أدناه)

---

### الخيار 2: بناء موقع جديد على Zoho Sites
**الفكرة:** بناء موقع ثابت جديد تماماً على Zoho Sites.

**العيوب:**
- ❌ إعادة بناء الموقع من الصفر
- ❌ فقدان جميع المميزات الديناميكية
- ❌ لا يوجد نظام إدارة محتوى
- ❌ لا يمكن تعديل المحتوى بسهولة
- ❌ لا يوجد نظام مستخدمين
- ❌ لوحة التحكم لن تعمل

**غير مُوصى به** لأنك ستفقد 90% من وظائف الموقع.

---

### الخيار 3: استخدام دومين Zoho للإشارة إلى Azure
**الفكرة:** ربط نطاق مخصص يديره Zoho للإشارة إلى الموقع على Azure.

**الخطوات:**
1. شراء نطاق عبر Zoho Domains أو أي مسجل آخر
2. توجيه DNS للإشارة إلى Azure App Service
3. إعداد SSL على Azure

---

## 🔗 دليل التكامل مع Zoho CRM (الخيار الأفضل)

### المرحلة 1: إعداد Zoho CRM

#### الخطوة 1: إنشاء حساب Zoho CRM
1. اذهب إلى [Zoho CRM](https://www.zoho.com/crm/)
2. سجل حساب جديد أو استخدم حساب Zoho الموجود
3. اختر الخطة المناسبة (Free أو Standard أو Professional)

#### الخطوة 2: إعداد الـ Modules
في Zoho CRM ستحتاج إلى:
- **Leads**: لطلبات التواصل الجديدة
- **Contacts**: للعملاء المؤكدين
- **Deals**: لطلبات عروض الأسعار والفرص الاستثمارية

#### الخطوة 3: الحصول على API Credentials
1. اذهب إلى [Zoho API Console](https://api-console.zoho.com/)
2. أنشئ تطبيق جديد (Self Client)
3. احصل على:
   - **Client ID**
   - **Client Secret**
   - **Refresh Token**

### المرحلة 2: تعديل كود Laravel

#### الخطوة 1: تثبيت مكتبة Zoho

```bash
composer require zohocrm/php-sdk-archive
# أو
composer require zohocrmclient/zohocrm-php
```

#### الخطوة 2: إضافة متغيرات البيئة
أضف هذه المتغيرات في ملف `.env`:

```env
# Zoho CRM Configuration
ZOHO_CLIENT_ID=your_client_id_here
ZOHO_CLIENT_SECRET=your_client_secret_here
ZOHO_REFRESH_TOKEN=your_refresh_token_here
ZOHO_REDIRECT_URI=https://ananywebapp-hwducydddteydcg5.westus3-01.azurewebsites.net/zoho/callback
ZOHO_ACCOUNTS_URL=https://accounts.zoho.com
ZOHO_API_BASE_URL=https://www.zohoapis.com
```

#### الخطوة 3: إنشاء خدمة Zoho CRM

**إنشاء ملف:** `app/Services/ZohoCrmService.php`

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ZohoCrmService
{
    private string $clientId;
    private string $clientSecret;
    private string $refreshToken;
    private string $accountsUrl;
    private string $apiBaseUrl;

    public function __construct()
    {
        $this->clientId = config('services.zoho.client_id');
        $this->clientSecret = config('services.zoho.client_secret');
        $this->refreshToken = config('services.zoho.refresh_token');
        $this->accountsUrl = config('services.zoho.accounts_url', 'https://accounts.zoho.com');
        $this->apiBaseUrl = config('services.zoho.api_base_url', 'https://www.zohoapis.com');
    }

    /**
     * Get access token (with caching)
     */
    private function getAccessToken(): string
    {
        return Cache::remember('zoho_access_token', 3500, function () {
            $response = Http::asForm()->post("{$this->accountsUrl}/oauth/v2/token", [
                'refresh_token' => $this->refreshToken,
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'refresh_token',
            ]);

            if ($response->failed()) {
                Log::error('Zoho token refresh failed', $response->json());
                throw new \Exception('Failed to refresh Zoho access token');
            }

            return $response->json('access_token');
        });
    }

    /**
     * Create a Lead in Zoho CRM
     */
    public function createLead(array $data): array
    {
        $leadData = [
            'data' => [[
                'Last_Name' => $data['name'] ?? 'Unknown',
                'Email' => $data['email'] ?? '',
                'Phone' => $data['phone'] ?? '',
                'Company' => $data['company'] ?? 'Not Specified',
                'Description' => $data['message'] ?? '',
                'Lead_Source' => 'Website',
                'Lead_Status' => 'Not Contacted',
            ]]
        ];

        return $this->makeRequest('POST', '/crm/v5/Leads', $leadData);
    }

    /**
     * Create a Deal (for quote requests)
     */
    public function createDeal(array $data): array
    {
        $dealData = [
            'data' => [[
                'Deal_Name' => 'Quote Request - ' . ($data['service'] ?? 'General'),
                'Stage' => 'Qualification',
                'Description' => $data['message'] ?? '',
                'Amount' => $data['estimated_budget'] ?? 0,
            ]]
        ];

        return $this->makeRequest('POST', '/crm/v5/Deals', $dealData);
    }

    /**
     * Create Contact in Zoho CRM
     */
    public function createContact(array $data): array
    {
        $contactData = [
            'data' => [[
                'Last_Name' => $data['name'] ?? 'Unknown',
                'Email' => $data['email'] ?? '',
                'Phone' => $data['phone'] ?? '',
                'Mailing_City' => $data['city'] ?? '',
                'Description' => $data['notes'] ?? '',
            ]]
        ];

        return $this->makeRequest('POST', '/crm/v5/Contacts', $contactData);
    }

    /**
     * Make API request to Zoho
     */
    private function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $accessToken = $this->getAccessToken();

        $response = Http::withHeaders([
            'Authorization' => "Zoho-oauthtoken {$accessToken}",
            'Content-Type' => 'application/json',
        ])->$method("{$this->apiBaseUrl}{$endpoint}", $data);

        if ($response->failed()) {
            Log::error('Zoho API request failed', [
                'endpoint' => $endpoint,
                'response' => $response->json()
            ]);
        }

        return $response->json();
    }
}
```

#### الخطوة 4: إضافة إعدادات Zoho

**تعديل ملف:** `config/services.php`

```php
'zoho' => [
    'client_id' => env('ZOHO_CLIENT_ID'),
    'client_secret' => env('ZOHO_CLIENT_SECRET'),
    'refresh_token' => env('ZOHO_REFRESH_TOKEN'),
    'redirect_uri' => env('ZOHO_REDIRECT_URI'),
    'accounts_url' => env('ZOHO_ACCOUNTS_URL', 'https://accounts.zoho.com'),
    'api_base_url' => env('ZOHO_API_BASE_URL', 'https://www.zohoapis.com'),
],
```

#### الخطوة 5: تعديل Controllers لإرسال البيانات

**تعديل** `ContactController` لإرسال البيانات إلى Zoho:

```php
<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Services\ZohoCrmService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request, ZohoCrmService $zohoService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Save to local database
        $contact = ContactSubmission::create($validated);

        // Send to Zoho CRM (async in production)
        try {
            $zohoService->createLead([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? '',
                'company' => $validated['company'] ?? '',
                'message' => $validated['message'],
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send to Zoho CRM', ['error' => $e->getMessage()]);
            // Don't fail the request, just log the error
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال رسالتك بنجاح'
        ]);
    }
}
```

---

## 📧 خيارات إضافية للتكامل

### التكامل مع Zoho Campaigns (Email Marketing)

```php
// إضافة المشتركين في النشرة البريدية
public function addToZohoCampaigns(string $email): void
{
    // API integration with Zoho Campaigns
}
```

### التكامل مع Zoho Desk (Support Tickets)

```php
// إنشاء تذكرة دعم من طلبات التواصل
public function createZohoDeskTicket(array $data): void
{
    // API integration with Zoho Desk
}
```

### التكامل مع Zoho Analytics

```php
// إرسال بيانات التحليلات
public function sendToZohoAnalytics(array $data): void
{
    // API integration with Zoho Analytics
}
```

---

## 🌐 ربط نطاق مخصص

### السيناريو: استخدام www.ananygroup.org

#### الخطوة 1: إعداد Azure Custom Domain
1. اذهب إلى Azure Portal > App Service
2. اختر **Custom domains**
3. أضف النطاق المخصص

#### الخطوة 2: إعداد DNS Records
أضف السجلات التالية في مدير DNS:

| Type | Name | Value |
|------|------|-------|
| A | @ | عنوان IP الخاص بـ Azure |
| CNAME | www | ananywebapp-hwducydddteydcg5.westus3-01.azurewebsites.net |
| TXT | asuid | معرف التحقق من Azure |

#### الخطوة 3: تفعيل SSL
1. في Azure، اختر **TLS/SSL settings**
2. اختر **Free App Service Managed Certificate**
3. أو ارفع شهادة SSL خاصة

---

## 📊 ملخص التكامل مع منتجات Zoho

| المنتج | الغرض | طريقة التكامل | الأولوية |
|--------|-------|---------------|----------|
| **Zoho CRM** | إدارة العملاء والفرص | REST API | ⭐⭐⭐ عالية |
| **Zoho Campaigns** | التسويق بالبريد | REST API | ⭐⭐ متوسطة |
| **Zoho Desk** | دعم العملاء | REST API | ⭐⭐ متوسطة |
| **Zoho Analytics** | التقارير والتحليلات | REST API | ⭐ منخفضة |
| **Zoho Books** | المحاسبة | REST API | ⭐ منخفضة |
| **Zoho Sites** | ❌ غير ممكن | لا يدعم PHP | - |

---

## 📋 خطة العمل المقترحة

### المرحلة 1: التكامل الأساسي (أسبوع واحد)
- [ ] إنشاء حساب Zoho CRM
- [ ] الحصول على API credentials
- [ ] إنشاء ZohoCrmService
- [ ] تعديل ContactController
- [ ] اختبار التكامل

### المرحلة 2: التكامل المتقدم (أسبوع ثاني)
- [ ] ربط QuoteRequestController بـ Zoho Deals
- [ ] ربط NewsletterController بـ Zoho Campaigns
- [ ] إعداد Webhooks للتحديثات الفورية

### المرحلة 3: الإنتاج (أسبوع ثالث)
- [ ] اختبار شامل
- [ ] نشر التحديثات على Azure
- [ ] مراقبة الأخطاء

---

## 🆘 الدعم والمساعدة

### وثائق Zoho API
- [Zoho CRM API v5](https://www.zoho.com/crm/developer/docs/api/v5/)
- [Zoho OAuth](https://www.zoho.com/crm/developer/docs/api/v5/oauth-overview.html)
- [Zoho Campaigns API](https://www.zoho.com/campaigns/help/api/)

### في حالة المشاكل
1. تحقق من الـ Logs في Laravel: `storage/logs/laravel.log`
2. تحقق من Zoho API Console للأخطاء
3. تأكد من صلاحية الـ Refresh Token

---

## ✅ الخلاصة

1. **الموقع لا يمكن رفعه على Zoho Sites** لأنه تطبيق Laravel ديناميكي.
2. **الحل الأفضل:** إبقاء الموقع على Azure + التكامل مع Zoho CRM عبر API.
3. **يمكن ربط النطاق المخصص** ليظهر كأنه موقع Zoho للعميل.
4. **التكامل مع Zoho CRM** سيوفر إدارة عملاء احترافية.

---

*تم إنشاء هذا الدليل في: يناير 2026*
*مشروع: مكتب عناني - Anany Office*
