<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New contact — {{ $submission->name }}</title>
</head>
<body style="font-family: -apple-system, system-ui, sans-serif; background: #fff; color: #000; padding: 32px;">
    <h1 style="font-weight: 800; letter-spacing: -0.02em; font-size: 28px;">New contact form submission</h1>

    <table cellpadding="8" cellspacing="0" border="0" style="border-collapse: collapse; margin-top: 16px;">
        <tr><td style="color:#888;">Name</td><td><strong>{{ $submission->name }}</strong></td></tr>
        <tr><td style="color:#888;">Email</td><td><a href="mailto:{{ $submission->email }}">{{ $submission->email }}</a></td></tr>
        @if($submission->phone)
            <tr><td style="color:#888;">Phone</td><td>{{ $submission->phone }}</td></tr>
        @endif
        <tr><td style="color:#888;">Locale</td><td>{{ strtoupper($submission->locale) }}</td></tr>
        <tr><td style="color:#888;">IP</td><td>{{ $submission->ip_address }}</td></tr>
        <tr><td style="color:#888;">Sent</td><td>{{ $submission->created_at?->toDayDateTimeString() }}</td></tr>
    </table>

    <hr style="border:0; border-top: 1px solid #e5e5e5; margin: 24px 0;">

    <p style="white-space: pre-wrap; line-height: 1.6; font-size: 16px;">{{ $submission->message }}</p>
</body>
</html>
