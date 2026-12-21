@php($wa = ($d['style'] ?? 'gold') === 'whatsapp')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
    <td align="center" style="padding:20px 48px 32px;">
        <table role="presentation" cellpadding="0" cellspacing="0"><tr>
            <td style="background:{{ ($d['style'] ?? 'gold') === 'outline' ? 'transparent' : '#c8a15a' }};border:1px solid #c8a15a;border-radius:4px;">
                <a href="{{ $d['url'] ?? url('/') }}" style="display:inline-block;padding:16px 34px;font-family:{!! $sans !!};font-size:13px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:{{ ($d['style'] ?? 'gold') === 'outline' ? $c['text'] : '#121418' }};text-decoration:none;">{{ $d['label'] ?? 'Learn more' }}</a>
            </td>
        </tr></table>
    </td>
</tr></table>
