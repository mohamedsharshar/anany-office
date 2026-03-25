@php
    $isAr = app()->getLocale() === 'ar';
@endphp

@extends('emails.layout')

@section('title', $isAr ? 'تم تأكيد الاشتراك في النشرة البريدية' : 'Newsletter Subscription Confirmed')
@section('heading', $isAr ? 'تم تأكيد اشتراكك' : 'Subscription confirmed')

@section('content')
    <p style="margin:0 0 16px;">
        {{ $isAr
            ? 'شكرًا لك — تم تأكيد اشتراكك في النشرة البريدية بنجاح.'
            : 'Thank you — your newsletter subscription has been confirmed successfully.' }}
    </p>

    <div style="padding:16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; margin:0 0 18px;">
        <div style="font-weight:700; color:#0f172a; margin:0 0 6px;">{{ $isAr ? 'البريد الإلكتروني:' : 'Email:' }}</div>
        <div style="color:#0f172a;">{{ $email }}</div>
    </div>

    <p style="margin:0; color:#64748b; font-size:13px; line-height:1.7;">
        {{ $isAr
            ? 'إذا لم تقم أنت بهذا الاشتراك، يمكنك تجاهل هذه الرسالة.'
            : 'If you did not request this subscription, you can ignore this email.' }}
    </p>
@endsection

@section('footer')
    {{ $isAr ? 'هذه رسالة تلقائية من موقعنا.' : 'This is an automated message from our website.' }}
@endsection

