<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use App\Models\Service;
use App\Models\WhatsappClick;
use Filament\Widgets\ChartWidget;

class LeadSourcesChart extends ChartWidget
{
    use WidgetAccess;

    protected static array $roles = ['sales'];

    protected static ?int $sort = 4;

    protected ?string $heading = 'Leads by service · 90 days';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $from = now()->subDays(90);
        $services = Service::orderBy('sort_order')->get(['id', 'title', 'nav_title']);
        $enq = Enquiry::where('created_at', '>=', $from)->selectRaw('service_id, count(*) c')->groupBy('service_id')->pluck('c', 'service_id');
        $wa = WhatsappClick::where('created_at', '>=', $from)->selectRaw('service_id, count(*) c')->groupBy('service_id')->pluck('c', 'service_id');

        return [
            'datasets' => [
                ['label' => 'Enquiries', 'data' => $services->map(fn ($s) => (int) ($enq[$s->id] ?? 0))->all(), 'backgroundColor' => '#c8a15a', 'borderRadius' => 3],
                ['label' => 'WhatsApp clicks', 'data' => $services->map(fn ($s) => (int) ($wa[$s->id] ?? 0))->all(), 'backgroundColor' => '#34d399', 'borderRadius' => 3],
            ],
            'labels' => $services->map(fn ($s) => $s->nav_title)->all(),
        ];
    }

    protected function getOptions(): array
    {
        return ['indexAxis' => 'y', 'plugins' => ['legend' => ['position' => 'bottom']], 'scales' => ['x' => ['stacked' => true, 'ticks' => ['precision' => 0]], 'y' => ['stacked' => true]]];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
