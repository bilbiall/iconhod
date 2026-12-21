@php
    $theme = $theme ?? 'signature';
    $dark = $theme === 'noir';
    $c = [
        'page' => $dark ? '#0d0f12' : '#e9e2d4',
        'card' => $dark ? '#16191e' : '#fbf8f2',
        'ink' => '#121418',
        'text' => $dark ? '#f3eee6' : '#121418',
        'muted' => $dark ? '#bdb4a6' : '#5b5348',
        'gold' => $dark ? '#c8a15a' : '#a8823d',
        'line' => $dark ? '#2c2a26' : '#e3d9c6',
    ];
    $serif = "'Bodoni Moda', Didot, 'Bodoni 72', Georgia, 'Times New Roman', serif";
    $sans = "Manrope, 'Segoe UI', Helvetica, Arial, sans-serif";
    $socials = collect(['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'])
        ->filter(fn ($l, $k) => filled(setting("social.$k")) && setting("social.$k") !== '#');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light dark">
    <title>{{ $subject ?? 'ICONHOD' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,600;0,6..96,700;1,6..96,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; width: 100% !important; -webkit-text-size-adjust: 100%; }
        img { border: 0; outline: none; text-decoration: none; display: block; }
        a { color: {{ $c['gold'] }}; }
        .prose p { margin: 0 0 16px; }
        .prose ul, .prose ol { margin: 0 0 16px; padding-left: 20px; }
        .prose li { margin-bottom: 6px; }
        .prose h2, .prose h3 { font-family: {!! $serif !!}; color: {{ $c['text'] }}; font-weight: 700; margin: 24px 0 10px; line-height: 1.2; }
        .prose a { color: {{ $c['gold'] }}; }
        .prose blockquote { margin: 20px 0; padding: 4px 0 4px 18px; border-left: 2px solid {{ $c['gold'] }}; font-family: {!! $serif !!}; font-style: italic; font-size: 20px; color: {{ $c['text'] }}; }
        @media (max-width: 620px) {
            .container { width: 100% !important; }
            .px { padding-left: 24px !important; padding-right: 24px !important; }
            .stack { display: block !important; width: 100% !important; }
            .stack-gap { padding: 0 0 16px 0 !important; }
            .h1 { font-size: 30px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:{{ $c['page'] }};">
    @if (! empty($preheader))
        <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:{{ $c['page'] }};">{{ $preheader }}&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;</div>
    @endif
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:{{ $c['page'] }};">
        <tr>
            <td align="center" style="padding:32px 12px;">
                <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;">
                    {{-- Header --}}
                    <tr>
                        <td align="center" style="background:{{ $c['ink'] }};padding:36px 24px 28px;">
                            <a href="{{ url('/') }}" style="text-decoration:none;"><img src="{{ asset('images/brand/email-logo-dark.png') }}" width="180" height="172" alt="ICONIC House of Designs" style="width:180px;height:172px;margin:0 auto;"></a>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:{{ $c['ink'] }};padding:0 0 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
                                <td width="45%" style="border-top:1px solid {{ $c['gold'] }};font-size:0;line-height:0;">&nbsp;</td>
                                <td width="10%" align="center" style="font-size:12px;line-height:12px;color:#c8a15a;">&#9670;</td>
                                <td width="45%" style="border-top:1px solid {{ $c['gold'] }};font-size:0;line-height:0;">&nbsp;</td>
                            </tr></table>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="background:{{ $c['card'] }};font-family:{!! $sans !!};color:{{ $c['text'] }};font-size:16px;line-height:1.7;">
                            {!! $body ?? '' !!}
                            @isset($slot){{ $slot }}@endisset
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td class="px" align="center" style="background:{{ $c['ink'] }};padding:36px 40px;font-family:{!! $sans !!};font-size:13px;line-height:1.7;color:#bdb4a6;">
                            <p style="margin:0 0 14px;font-family:{!! $serif !!};font-size:22px;color:#f3eee6;">Let's build something <em style="color:#c8a15a;">iconic.</em></p>
                            @if ($socials->isNotEmpty())
                                <p style="margin:0 0 16px;">
                                    @foreach ($socials as $key => $label)
                                        <a href="{{ setting("social.$key") }}" style="color:#c8a15a;text-decoration:none;font-weight:700;letter-spacing:1px;text-transform:uppercase;font-size:11px;">{{ $label }}</a>@if (! $loop->last)<span style="color:#5b5348;">&nbsp;&nbsp;&#9670;&nbsp;&nbsp;</span>@endif
                                    @endforeach
                                </p>
                            @endif
                            <p style="margin:0;">{{ setting('general.legal_name') }} · {{ setting('contact.address') }}<br>
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('contact.phone')) }}" style="color:#bdb4a6;text-decoration:none;">{{ setting('contact.phone') }}</a> ·
                                <a href="mailto:{{ setting('contact.email') }}" style="color:#bdb4a6;text-decoration:none;">{{ setting('contact.email') }}</a></p>
                            @if (! empty($unsubscribeUrl))
                                <p style="margin:18px 0 0;font-size:12px;color:#8c8478;">You are receiving this because you subscribed at {{ parse_url(url('/'), PHP_URL_HOST) }}.<br>
                                    <a href="{{ $unsubscribeUrl }}" style="color:#c8a15a;">Unsubscribe</a></p>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    @if (! empty($pixelUrl))<img src="{{ $pixelUrl }}" width="1" height="1" alt="" style="display:block;width:1px;height:1px;border:0;">@endif
</body>
</html>
