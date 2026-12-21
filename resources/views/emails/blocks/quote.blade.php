<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
    <td class="px" align="center" style="padding:32px 56px;background:{{ $c['soft'] }};">
        <p style="margin:0;font-family:{!! $serif !!};font-size:44px;line-height:1;color:{{ $c['gold'] }};">&ldquo;</p>
        <p style="margin:0;font-family:{!! $serif !!};font-size:22px;line-height:1.45;font-style:italic;color:{{ $c['text'] }};">{{ $d['text'] ?? '' }}</p>
        @if (! empty($d['author']))<p style="margin:14px 0 0;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:{{ $c['muted'] }};">{{ $d['author'] }}</p>@endif
    </td>
</tr></table>
