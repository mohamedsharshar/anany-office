@php
    $isAr = app()->getLocale() === 'ar';
    $dir = $isAr ? 'rtl' : 'ltr';
    $appName = config('app.name');
    $appUrl = config('app.url');
    $logoUrl = asset('logo.png');
@endphp

<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $dir }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>@yield('title', $appName)</title>
</head>

<body style="margin:0; padding:24px; background:#f8fafc; color:#0f172a; font-family:Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;">
        <tr>
            <td align="center" style="padding:0;">
                <table role="presentation" width="720" cellspacing="0" cellpadding="0" border="0" style="max-width:720px; width:100%; border-collapse:separate; background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden;">
                    <tr>
                        <td style="padding:18px 24px; background:#1d4ed8; color:#ffffff;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;">
                                <tr>
                                    <td style="vertical-align:middle; width:52px;">
                                        <span style="display:inline-block; background:#ffffff; border-radius:9999px; padding:6px; border:1px solid rgba(226,232,240,0.9);">
                                            <img src="{{ $logoUrl }}" width="36" height="36" alt="{{ $appName }}" style="display:block; width:36px; height:36px; border:0; outline:none; text-decoration:none;">
                                        </span>
                                    </td>
                                    <td style="vertical-align:middle; {{ $isAr ? 'padding-right:12px;' : 'padding-left:12px;' }}">
                                        <div style="font-size:16px; font-weight:700; letter-spacing:0.2px; line-height:1.2;">
                                            {{ $appName }}
                                        </div>
                                        <div style="font-size:12px; opacity:0.9; line-height:1.2;">
                                            {{ $isAr ? 'إشعار عبر البريد الإلكتروني' : 'Email notification' }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px;">
                            @hasSection('heading')
                                <h1 style="margin:0 0 14px; font-size:22px; line-height:1.3; color:#0f172a;">
                                    @yield('heading')
                                </h1>
                            @endif

                            <div style="font-size:14px; line-height:1.7; color:#334155;">
                                @yield('content')
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:16px 24px; background:#f8fafc; border-top:1px solid #e2e8f0; color:#64748b; font-size:12px; line-height:1.6;">
                            <div>
                                @yield('footer')
                            </div>
                            @if (filled($appUrl))
                                <div style="margin-top:10px;">
                                    <a href="{{ $appUrl }}" style="color:#2563eb; text-decoration:none;">{{ $appUrl }}</a>
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
