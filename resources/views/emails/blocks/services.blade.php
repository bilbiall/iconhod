@php($services = \App\Models\Service::whereIn('id', (array) ($d['service_ids'] ?? []))->orderBy('sort_order')->get())
@if ($services->isNotEmpty())
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
    <td class="px" style="padding:24px 48px;">
        @if (! empty($d['heading']))<h2 style="margin:0 0 14px;font-family:{!! $serif !!};font-size:26px;color:{{ $c['text'] }};">{{ $d['heading'] }}</h2>@endif
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
            @foreach ($services as $s)
                <tr><td style="border-top:1px solid {{ $c['line'] }};padding:14px 0;">
                    <a href="{{ route('services.show', $s->slug) }}" style="text-decoration:none;">
                        <span style="font-family:{!! $serif !!};font-size:14px;color:{{ $c['gold'] }};">{{ $s->number }}</span>&nbsp;&nbsp;
                        <span style="font-family:{!! $serif !!};font-size:19px;font-weight:700;color:{{ $c['text'] }};">{{ $s->title }}</span><br>
                        <span style="font-size:14px;color:{{ $c['muted'] }};">{{ $s->short_description }}</span>
                    </a>
                </td></tr>
            @endforeach
        </table>
    </td>
</tr></table>
@endif
