<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $details['subject_line'] ?? 'Website Form Submission' }}</title>
</head>

<body style="margin:0; padding:24px; background:#f8fafc; color:#0f172a; font-family:Arial, sans-serif;">
    <div style="max-width:720px; margin:0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden;">
        <div style="background:#1d4ed8; color:#ffffff; padding:20px 24px;">
            <h1 style="margin:0; font-size:24px;">{{ $details['heading'] ?? 'New website form submission' }}</h1>
        </div>

        <div style="padding:24px;">
            <p style="margin-top:0; margin-bottom:20px; color:#475569;">
                A new submission was received from the website.
            </p>

            <table style="width:100%; border-collapse:collapse; margin-bottom:20px;">
                <tbody>
                    @foreach (($details['fields'] ?? []) as $label => $value)
                        <tr>
                            <td style="width:180px; padding:10px 12px; border:1px solid #e2e8f0; background:#f8fafc; font-weight:700;">{{ $label }}</td>
                            <td style="padding:10px 12px; border:1px solid #e2e8f0;">{{ $value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if (!empty($details['message']))
                <div style="margin-bottom:20px;">
                    <h2 style="margin:0 0 10px; font-size:18px;">Message</h2>
                    <div style="padding:16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; white-space:pre-line;">{{ $details['message'] }}</div>
                </div>
            @endif

            @if (!empty($details['file_url']))
                <div style="margin-bottom:20px;">
                    <h2 style="margin:0 0 10px; font-size:18px;">Attachment</h2>
                    <a href="{{ $details['file_url'] }}" style="color:#2563eb;">{{ $details['file_url'] }}</a>
                </div>
            @endif
        </div>
    </div>
</body>

</html>
