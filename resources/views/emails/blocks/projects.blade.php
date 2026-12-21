@php($projects = \App\Models\Project::with(['media', 'service'])->whereIn('id', (array) ($d['project_ids'] ?? []))->get()->sortBy(fn ($p) => array_search($p->id, (array) $d['project_ids'])))
@if ($projects->isNotEmpty())
<table role="presentation" width="100%" cellpadding="0" cellspacing="0">
    @if (! empty($d['heading']))
        <tr><td class="px" align="center" style="padding:28px 48px 8px;"><h2 style="margin:0;font-family:{!! $serif !!};font-size:26px;color:{{ $c['text'] }};">{{ $d['heading'] }}</h2></td></tr>
    @endif
    <tr><td class="px" style="padding:16px 40px 24px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
            @foreach ($projects->chunk(2) as $row)
                <tr>
                    @foreach ($row as $p)
                        <td class="stack {{ $loop->first ? 'stack-gap' : '' }}" width="50%" valign="top" style="padding:0 8px 18px;">
                            <a href="{{ route('projects.show', $p->slug) }}" style="text-decoration:none;color:{{ $c['text'] }};">
                                <img src="{{ img($p->cover, 800) }}" width="252" alt="{{ $p->title }}" style="width:100%;max-width:252px;height:auto;">
                                <p style="margin:12px 0 2px;font-family:{!! $sans !!};font-size:10px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:{{ $c['gold'] }};">{{ $p->service?->nav_title }}</p>
                                <p style="margin:0;font-family:{!! $serif !!};font-size:19px;line-height:1.25;font-weight:700;color:{{ $c['text'] }};">{{ $p->title }}</p>
                                <p style="margin:4px 0 0;font-size:13px;color:{{ $c['muted'] }};">{{ $p->location }} · {{ $p->year }}</p>
                            </a>
                        </td>
                    @endforeach
                    @if ($row->count() === 1)<td class="stack" width="50%">&nbsp;</td>@endif
                </tr>
            @endforeach
        </table>
    </td></tr>
</table>
@endif
