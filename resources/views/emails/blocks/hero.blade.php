@if (! empty($d['image_url']))
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td>
    <img src="{{ $d['image_url'] }}" width="600" alt="{{ $d['heading'] ?? '' }}" style="width:100%;max-width:600px;height:auto;">
</td></tr></table>
@endif
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
    <td class="px" align="center" style="padding:44px 48px 12px;text-align:center;">
        @if (! empty($d['eyebrow']))<p style="margin:0 0 14px;font-family:{!! $sans !!};font-size:11px;font-weight:700;letter-spacing:4px;text-transform:uppercase;color:{{ $c['gold'] }};">{{ $d['eyebrow'] }}</p>@endif
        <h1 class="h1" style="margin:0;font-family:{!! $serif !!};font-size:38px;line-height:1.1;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:{{ $c['text'] }};">{!! nl2br(e($d['heading'] ?? '')) !!}</h1>
        @if (! empty($d['text']))<p style="margin:18px 0 0;font-size:16px;line-height:1.7;color:{{ $c['muted'] }};">{{ $d['text'] }}</p>@endif
    </td>
</tr></table>
