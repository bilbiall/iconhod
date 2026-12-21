<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use App\Models\PageView;
use App\Models\WhatsappClick;
use Filament\Widgets\ChartWidget;

class TrafficChart extends ChartWidget
{
    use WidgetAccess;

    protected static array $roles = ['sales'];

    protected static ?int $sort = 2;

    protected ?string $heading = 'Visitors & leads';

    protected ?string $description = 'Unique visitors per day, with enquiries and WhatsApp clicks.';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'];
    }

    protected function getData(): array
    {
        $days = (int) $this->filter;
        $visitors = static::daily(PageView::class, $days, null, 'created_at', 'count(distinct visitor_hash)');
        $enquiries = static::daily(Enquiry::class, $days);
        $clicks = static::daily(WhatsappClick::class, $days);

        return [
            'datasets' => [
                ['label' => 'Visitors', 'data' => array_values($visitors), 'borderColor' => '#c8a15a', 'backgroundColor' => 'rgba(200,161,90,.12)', 'fill' => true, 'tension' => .35, 'yAxisID' => 'y'],
                ['label' => 'Enquiries', 'data' => array_values($enquiries), 'borderColor' => '#60a5fa', 'backgroundColor' => '#60a5fa', 'tension' => .35, 'yAxisID' => 'y1'],
                ['label' => 'WhatsApp clicks', 'data' => array_values($clicks), 'borderColor' => '#34d399', 'backgroundColor' => '#34d399', 'tension' => .35, 'yAxisID' => 'y1'],
            ],
            'labels' => collect(array_keys($visitors))->map(fn ($d) => \Carbon\Carbon::parse($d)->format('j M'))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => [
                'y' => ['beginAtZero' => true, 'position' => 'left', 'ticks' => ['precision' => 0]],
                'y1' => ['beginAtZero' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'ticks' => ['precision' => 0]],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
