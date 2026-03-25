<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <title>{{ app()->getLocale() == 'ar' ? 'تم تأكيد الاشتراك في النشرة البريدية' : 'Newsletter Subscription Confirmed' }}</title>
</head>

<body style="margin:0; padding:24px; background:#f8fafc; color:#0f172a; font-family:Arial, sans-serif;">
    <div style="max-width:720px; margin:0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden;">
        <div style="background:#1d4ed8; color:#ffffff; padding:20px 24px;">
            <h1 style="margin:0; font-size:24px;">
                {{ app()->getLocale() == 'ar' ? 'مرحبًا' : 'Hello' }}
            </h1>
        </div>

        <div style="padding:24px;">
            <p style="margin-top:0; margin-bottom:16px; color:#475569; line-height:1.6;">
                {{ app()->getLocale() == 'ar'
                    ? 'تم تأكيد اشتراكك في النشرة البريدية بنجاح.'
                    : 'Your newsletter subscription has been confirmed successfully.' }}
            </p>

            <div style="padding:16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:20px;">
                <p style="margin:0; font-weight:700; color:#0f172a;">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني:' : 'Email:' }}</p>
                <p style="margin:6px 0 0; color:#0f172a;">{{ $email }}</p>
            </div>

            <p style="margin:0; color:#64748b; font-size:14px; line-height:1.6;">
                {{ app()->getLocale() == 'ar'
                    ? 'إذا لم تقم أنت بهذا الاشتراك، يمكنك تجاهل هذه الرسالة.'
                    : 'If you did not request this subscription, you can ignore this email.' }}
            </p>
        </div>
    </div>
</body>

</html>
