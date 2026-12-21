<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
    <td style="padding:16px 32px 40px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#4a0f17;border:1px solid #c8a15a;"><tr>
            <td class="px" align="center" style="padding:40px 36px;">
                <p style="margin:0;font-family:{!! $serif !!};font-size:28px;line-height:1.15;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#f6f1e8;">{{ $d['heading'] ?? 'Ready to build your dream space?' }}</p>
                @if (! empty($d['text']))<p style="margin:12px 0 0;font-size:15px;color:#e8d3a2;">{{ $d['text'] }}</p>@endif
                <table role="presentation" cellpadding="0" cellspacing="0" style="margin:24px auto 0;"><tr>
                    <td style="background:#c8a15a;border-radius:4px;"><a href="{{ wa_link('newsletter') }}" style="display:inline-block;padding:15px 30px;font-family:{!! $sans !!};font-size:13px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#121418;text-decoration:none;">{{ $d['label'] ?? 'Get a quote on WhatsApp' }}</a></td>
                </tr></table>
            </td>
        </tr></table>
    </td>
</tr></table>
