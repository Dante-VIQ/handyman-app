<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#1f2933;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f8;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:8px;overflow:hidden;">
                    <tr>
                        <td style="background:#0b4a61;color:#ffffff;padding:20px 28px;font-size:20px;font-weight:bold;">
                            {{ config('business.name') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <h1 style="margin:0 0 12px;font-size:22px;">{{ $heading }}</h1>
                            @foreach ((array) $intro as $line)
                                <p style="margin:0 0 12px;line-height:1.5;">{{ $line }}</p>
                            @endforeach

                            @if (!empty($details))
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:16px 0;border-top:1px solid #e4e7eb;">
                                    @foreach ($details as $label => $value)
                                        <tr>
                                            <td style="padding:8px 0;border-bottom:1px solid #e4e7eb;color:#616e7c;width:38%;vertical-align:top;">{{ $label }}</td>
                                            <td style="padding:8px 0;border-bottom:1px solid #e4e7eb;vertical-align:top;">{!! nl2br(e($value)) !!}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            @endif

                            @if (!empty($actionUrl))
                                <p style="margin:20px 0;">
                                    <a href="{{ $actionUrl }}" style="background:#d97706;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;display:inline-block;font-weight:bold;">{{ $actionLabel ?? 'View booking' }}</a>
                                </p>
                            @endif

                            @if (!empty($footerNote))
                                <p style="margin:16px 0 0;line-height:1.5;color:#616e7c;">{{ $footerNote }}</p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f4f6f8;padding:16px 28px;font-size:13px;color:#616e7c;">
                            {{ config('business.name') }} &middot; {{ config('business.city') }}, {{ config('business.region') }}<br>
                            Call <a href="tel:{{ config('business.phone_e164') }}" style="color:#0b4a61;">{{ config('business.phone') }}</a>
                            @if (config('business.email'))
                                &middot; <a href="mailto:{{ config('business.email') }}" style="color:#0b4a61;">{{ config('business.email') }}</a>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
