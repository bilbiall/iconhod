<?php

namespace App\Filament\Widgets;

use App\Enums\EnquiryStatus;
use App\Models\Enquiry;
use App\Models\PageView;
use App\Models\WhatsappClick;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LeadStats extends StatsOverviewWidget
{
    use WidgetAccess;

    protected static array $roles = ['sales'];

    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $days = 30;
        $from = now()->subDays($days);
        $prev = [now()->subDays($days * 2), $from];

        $visitors = PageView::where('created_at', '>=', $from)->distinct('visitor_hash')->count('visitor_hash');
        $visitorsPrev = PageView::whereBetween('created_at', $prev)->distinct('visitor_hash')->count('visitor_hash');
        $enquiries = Enquiry::where('created_at', '>=', $from)->where('status', '!=', EnquiryStatus::Spam)->count();
        $enquiriesPrev = Enquiry::whereBetween('created_at', $prev)->where('status', '!=', EnquiryStatus::Spam)->count();
        $clicks = WhatsappClick::where('created_at', '>=', $from)->count();
        $clicksPrev = WhatsappClick::whereBetween('created_at', $prev)->count();
        $won = Enquiry::where('status', EnquiryStatus::Won)->where('updated_at', '>=', $from)->count();
        $wonValue = Enquiry::where('status', EnquiryStatus::Won)->where('updated_at', '>=', $from)->sum('quote_amount');
        $leads = $enquiries + $clicks;
        $rate = $visitors ? round($leads / $visitors * 100, 1) : 0;

        $trend = function (int $now, int $before) {
            if (! $before) {
                return $now ? 'New this period' : 'No change';
            }
            $p = round(($now - $before) / $before * 100);

            return ($p >= 0 ? '+' : '').$p.'% vs previous 30 days';
        };
        $icon = fn (int $now, int $before) => $now >= $before ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown;
        $color = fn (int $now, int $before) => $now >= $before ? 'success' : 'danger';

        return [
            Stat::make('Visitors · 30 days', number_format($visitors))
                ->description($trend($visitors, $visitorsPrev))->descriptionIcon($icon($visitors, $visitorsPrev))->color($color($visitors, $visitorsPrev))
                ->chart(array_values(static::daily(PageView::class, 14, null, 'created_at', 'count(distinct visitor_hash)'))),
            Stat::make('Enquiries · 30 days', number_format($enquiries))
                ->description($trend($enquiries, $enquiriesPrev))->descriptionIcon($icon($enquiries, $enquiriesPrev))->color($color($enquiries, $enquiriesPrev))
                ->chart(array_values(static::daily(Enquiry::class, 14)))
                ->url(route('filament.admin.resources.enquiries.index')),
            Stat::make('WhatsApp clicks · 30 days', number_format($clicks))
                ->description($trend($clicks, $clicksPrev))->descriptionIcon($icon($clicks, $clicksPrev))->color($color($clicks, $clicksPrev))
                ->chart(array_values(static::daily(WhatsappClick::class, 14)))
                ->url(route('filament.admin.resources.whatsapp-clicks.index')),
            Stat::make('Visitor → lead rate', $rate.'%')
                ->description($won ? $won.' won · KES '.number_format($wonValue) : 'Enquiries + WhatsApp clicks ÷ visitors')
                ->descriptionIcon(Heroicon::OutlinedTrophy)->color('primary'),
        ];
    }
}
