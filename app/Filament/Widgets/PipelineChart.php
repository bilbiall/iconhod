<?php

namespace App\Filament\Widgets;

use App\Enums\EnquiryStatus;
use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

class PipelineChart extends ChartWidget
{
    use WidgetAccess;

    protected static array $roles = ['sales'];

    protected static ?int $sort = 3;

    protected ?string $heading = 'Pipeline';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $counts = Enquiry::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $colors = ['new' => '#60a5fa', 'contacted' => '#fbbf24', 'site_visit' => '#c8a15a', 'quoted' => '#a8823d', 'won' => '#34d399', 'lost' => '#f87171'];

        return [
            'datasets' => [[
                'data' => collect(EnquiryStatus::pipeline())->map(fn ($s) => (int) ($counts[$s->value] ?? 0))->all(),
                'backgroundColor' => collect(EnquiryStatus::pipeline())->map(fn ($s) => $colors[$s->value])->all(),
                'borderWidth' => 0,
            ]],
            'labels' => collect(EnquiryStatus::pipeline())->map->getLabel()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return ['plugins' => ['legend' => ['position' => 'right']], 'cutout' => '62%', 'scales' => ['x' => ['display' => false], 'y' => ['display' => false]]];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
