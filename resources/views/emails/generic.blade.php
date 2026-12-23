<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>{{ $subjectLine ?? 'Notification' }}</title></head>
<body style="font-family:Arial,sans-serif;color:#1b1a18;background:#faf8f5;padding:24px;">
<div style="max-width:600px;margin:auto;background:#fff;padding:32px;border:1px solid #e6e0d8;">
    <h1 style="font-family:Georgia,serif;margin:0 0 16px;">{{ $storeName }}</h1>
    <p>{!! nl2br(e($body ?? '')) !!}</p>
    <p style="font-size:11px;color:#8a857e;margin-top:24px;">© {{ date('Y') }} {{ $storeName }}</p>
</div>
</body>
</html>
