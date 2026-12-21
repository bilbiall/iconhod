<?php

namespace App\Filament\Widgets;

use App\Models\Newsletter;
use App\Models\NewsletterClick;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Shown on a campaign's page: delivery, opens, clicks and the most-clicked links */
class NewsletterStats extends StatsOverviewWidget
{
    public ?Newsletter $record = null;

    protected ?string $pollingInterval = '15s';

    protected static bool $isDiscovered = false;

    protected function getStats(): array
    {
        $n = $this->record;
        $s = $n->stats();
        $queued = max(0, $n->recipients_count - $s['sent'] - $s['failed']);
        $top = NewsletterClick::whereIn('newsletter_send_id', $n->sends()->select('id'))
            ->selectRaw('url, count(*) c')->groupBy('url')->orderByDesc('c')->first();

        return [
            Stat::make('Delivered', number_format($s['sent']).' / '.number_format($n->recipients_count))
                ->description($queued ? $queued.' still sending…' : ($s['failed'] ? $s['failed'].' failed' : 'All delivered to the mail server'))
                ->color($s['failed'] ? 'danger' : 'success'),
            Stat::make('Opened', $s['open_rate'].'%')->description(number_format($s['opened']).' people opened it')->color('primary'),
            Stat::make('Clicked', $s['click_rate'].'%')->description(number_format($s['clicked']).' people clicked a link')->color('primary'),
            Stat::make('Top link', $top ? number_format($top->c).' clicks' : '—')
                ->description($top ? str(preg_replace('#^https?://[^/]+#', '', $top->url) ?: '/')->limit(45) : 'No clicks yet'),
        ];
    }
}
