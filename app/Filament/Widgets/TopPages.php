<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\Widget;

class TopPages extends Widget
{
    use WidgetAccess;

    protected static array $roles = ['sales', 'editor'];

    protected static ?int $sort = 6;

    protected string $view = 'filament.widgets.top-pages';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $from = now()->subDays(30);
        $base = fn () => PageView::where('created_at', '>=', $from);

        return [
            'pages' => $base()->selectRaw('path, count(*) as views, count(distinct visitor_hash) as visitors')->groupBy('path')->orderByDesc('views')->limit(8)->get(),
            'referrers' => $base()->whereNotNull('referrer_host')->selectRaw('referrer_host as label, count(distinct visitor_hash) as c')->groupBy('referrer_host')->orderByDesc('c')->limit(6)->get(),
            'devices' => $base()->selectRaw('device as label, count(distinct visitor_hash) as c')->groupBy('device')->orderByDesc('c')->get(),
            'ga' => setting('seo.ga4_measurement_id'),
        ];
    }
}
