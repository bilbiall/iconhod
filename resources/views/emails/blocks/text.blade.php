<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
    <td class="px prose" style="padding:24px 48px;font-size:16px;line-height:1.75;color:{{ $c['muted'] }};">
        @if (! empty($d['heading']))<h2 style="margin:0 0 12px;font-family:{!! $serif !!};font-size:26px;line-height:1.2;color:{{ $c['text'] }};">{{ $d['heading'] }}</h2>@endif
        {!! $d['content'] ?? '' !!}
    </td>
</tr></table>
