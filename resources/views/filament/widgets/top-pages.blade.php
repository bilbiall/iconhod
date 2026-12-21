<x-filament-widgets::widget>
    <x-filament::section heading="Website traffic · 30 days" description="Counted by the site itself: no cookies, bots and admin visits excluded.">
        <x-slot name="afterHeader">
            @if ($ga)
                <x-filament::link href="https://analytics.google.com/" target="_blank" icon="heroicon-m-arrow-top-right-on-square" size="sm">Google Analytics</x-filament::link>
            @else
                <x-filament::link :href="\App\Filament\Pages\Settings\ManageSeo::getUrl()" icon="heroicon-m-link" size="sm">Connect Google Analytics</x-filament::link>
            @endif
        </x-slot>
        <div style="display:grid;gap:2rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
            <div style="grid-column:span 2 / span 2;min-width:0">
                <p class="fi-section-header-description" style="margin-bottom:.5rem;font-weight:600">Top pages</p>
                <table style="width:100%;font-size:.875rem">
                    <thead><tr style="text-align:left;opacity:.6"><th style="padding:.25rem 0;font-weight:500">Page</th><th style="text-align:right;font-weight:500">Visitors</th><th style="text-align:right;font-weight:500">Views</th></tr></thead>
                    <tbody>
                        @forelse ($pages as $p)
                            <tr style="border-top:1px solid rgb(127 127 127 / .15)"><td style="padding:.45rem 0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:0;width:70%"><a href="{{ url($p->path) }}" target="_blank" style="color:inherit">{{ $p->path }}</a></td><td style="text-align:right">{{ number_format($p->visitors) }}</td><td style="text-align:right;opacity:.65">{{ number_format($p->views) }}</td></tr>
                        @empty
                            <tr><td colspan="3" style="padding:1rem 0;opacity:.6">No visits recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                <p class="fi-section-header-description" style="margin-bottom:.5rem;font-weight:600">Where visitors come from</p>
                @forelse ($referrers as $r)
                    <div style="display:flex;justify-content:space-between;padding:.35rem 0;border-top:1px solid rgb(127 127 127 / .15);font-size:.875rem"><span>{{ $r->label }}</span><strong>{{ $r->c }}</strong></div>
                @empty
                    <p style="font-size:.875rem;opacity:.6">Mostly direct visits so far.</p>
                @endforelse
                <p class="fi-section-header-description" style="margin:1.25rem 0 .5rem;font-weight:600">Devices</p>
                @php($total = max(1, $devices->sum('c')))
                @foreach ($devices as $d)
                    <div style="font-size:.875rem;margin-bottom:.5rem">
                        <div style="display:flex;justify-content:space-between"><span style="text-transform:capitalize">{{ $d->label ?? 'unknown' }}</span><span>{{ round($d->c / $total * 100) }}%</span></div>
                        <div style="height:4px;border-radius:9px;background:rgb(127 127 127 / .2);margin-top:.25rem"><div style="height:4px;border-radius:9px;background:#c8a15a;width:{{ round($d->c / $total * 100) }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
