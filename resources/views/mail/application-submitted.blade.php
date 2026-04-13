<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background-color:#f4f4f5;font-family:system-ui,sans-serif;line-height:1.5;color:#1a1a2e;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f4f5;padding:24px 12px;">
    <tr><td align="center">
        <table role="presentation" width="100%" style="max-width:560px;background:#fff;border-radius:8px;padding:28px 24px;">
            <tr><td>
                <p style="margin:0 0 16px;">{{ __('Hello :name,', ['name' => $application->name]) }}</p>
                <p style="margin:0 0 16px;">{{ __('Thank you for applying to :app. We have received your application and will review it soon.', ['app' => config('app.name')]) }}</p>
                <p style="margin:0 0 8px;font-size:14px;color:#5c5c66;"><strong>{{ __('Reference') }}:</strong> #{{ $application->id }}</p>
                <p style="margin:0;font-size:14px;color:#5c5c66;"><strong>{{ __('Email') }}:</strong> {{ $application->email }}</p>
            </td></tr>
            <tr><td style="padding-top:24px;border-top:1px solid #e8e8ea;font-size:12px;color:#5c5c66;">{{ config('app.name') }}</td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
