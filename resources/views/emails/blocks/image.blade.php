@if (! empty($d['image_url']))
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
    <td class="px" style="padding:16px 48px;">
        @if (! empty($d['url']))<a href="{{ $d['url'] }}">@endif
        <img src="{{ $d['image_url'] }}" width="504" alt="{{ $d['caption'] ?? '' }}" style="width:100%;max-width:504px;height:auto;">
        @if (! empty($d['url']))</a>@endif
        @if (! empty($d['caption']))<p style="margin:10px 0 0;font-size:13px;font-style:italic;color:{{ $c['muted'] }};text-align:center;">{{ $d['caption'] }}</p>@endif
    </td>
</tr></table>
@endif
