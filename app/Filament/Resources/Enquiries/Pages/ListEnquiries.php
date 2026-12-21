<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Enums\EnquiryStatus;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListEnquiries extends ListRecords
{
    protected static string $resource = EnquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('board')->label('Pipeline board')->icon('heroicon-o-view-columns')->color('gray')->url(fn () => \App\Filament\Pages\EnquiryBoard::getUrl()),
            Action::make('export')->label('Export CSV')->icon('heroicon-o-arrow-down-tray')->color('gray')->action(fn () => $this->exportCsv()),
            CreateAction::make()->label('Add enquiry'),
        ];
    }

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('All')];
        foreach (EnquiryStatus::cases() as $status) {
            $tabs[$status->value] = Tab::make($status->getLabel())
                ->badge(fn () => Enquiry::where('status', $status)->count() ?: null)
                ->badgeColor($status->getColor())
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', $status));
        }

        return $tabs;
    }

    public function exportCsv()
    {
        $rows = $this->getFilteredSortedTableQuery()->with('service')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference', 'Date', 'Name', 'Phone', 'Email', 'Service', 'Location', 'Budget', 'Timeline', 'Status', 'Quote (KES)', 'Source', 'Campaign', 'Message']);
            foreach ($rows as $e) {
                fputcsv($out, [$e->reference, $e->created_at->format('Y-m-d H:i'), $e->name, '+'.$e->whatsapp_phone, $e->email, $e->service?->title, $e->location, $e->budget_label, $e->timeline_label, $e->status->getLabel(), $e->quote_amount, $e->source, $e->utm_source, $e->message]);
            }
            fclose($out);
        }, 'iconhod-enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
