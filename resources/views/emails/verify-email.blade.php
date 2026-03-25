@php
    $isAr = app()->getLocale() === 'ar';
@endphp

@extends('emails.layout')

@section('title', $isAr ? 'تأكيد البريد الإلكتروني' : 'Verify Email Address')
@section('heading', $isAr ? 'تأكيد البريد الإلكتروني' : 'Verify your email address')

@section('content')
    <p style="margin:0 0 14px;">
        {{ $isAr
            ? 'لتفعيل حسابك، برجاء الضغط على زر تأكيد البريد الإلكتروني.'
            : 'To activate your account, please click the button below to verify your email address.' }}
    </p>

    <div style="margin:20px 0 22px; text-align:center;">
        <a href="{{ $actionUrl }}" target="_blank" rel="noopener"
            style="display:inline-block; background:#1d4ed8; color:#ffffff; text-decoration:none; padding:12px 18px; border-radius:10px; font-weight:700;">
            {{ $isAr ? 'تأكيد البريد الإلكتروني' : 'Verify Email' }}
        </a>
    </div>

    <p style="margin:0; color:#64748b; font-size:13px; line-height:1.7;">
        {{ $isAr
            ? 'إذا لم تتمكن من الضغط على الزر، انسخ الرابط التالي والصقه في المتصفح:'
            : 'If you’re having trouble clicking the button, copy and paste this URL into your browser:' }}
    </p>

    <p style="margin:10px 0 0; font-size:12px; line-height:1.6; word-break:break-all;">
        <a href="{{ $actionUrl }}" style="color:#2563eb; text-decoration:none;">{{ $actionUrl }}</a>
    </p>
@endsection

@section('footer')
    {{ $isAr ? 'إذا لم تقم بإنشاء هذا الحساب، يمكنك تجاهل هذه الرسالة.' : 'If you did not create an account, no further action is required.' }}
@endsection
