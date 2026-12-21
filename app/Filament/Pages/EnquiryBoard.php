<?php

namespace App\Filament\Pages;

use App\Enums\EnquiryStatus;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/** Drag-and-drop pipeline: move a card to change its status */
class EnquiryBoard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedViewColumns;

    protected static string|UnitEnum|null $navigationGroup = 'Leads';

    protected static ?string $navigationLabel = 'Pipeline board';

    protected static ?string $title = 'Pipeline board';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.enquiry-board';

    public bool $showClosed = false;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasAnyAccess(['sales']);
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }

    public function moveEnquiry(int $id, string $status): void
    {
        $enquiry = Enquiry::findOrFail($id);
        $new = EnquiryStatus::from($status);
        if ($enquiry->status === $new) {
            return;
        }
        $enquiry->update(['status' => $new]);
        Notification::make()->title($enquiry->name.' moved to '.$new->getLabel())->success()->send();
    }

    protected function getViewData(): array
    {
        $statuses = $this->showClosed ? EnquiryStatus::pipeline() : [EnquiryStatus::New, EnquiryStatus::Contacted, EnquiryStatus::SiteVisit, EnquiryStatus::Quoted];
        $enquiries = Enquiry::with('service')
            ->whereIn('status', $statuses)
            ->when($this->showClosed, fn ($q) => $q->where(fn ($q) => $q->whereNotIn('status', [EnquiryStatus::Won, EnquiryStatus::Lost])->orWhere('updated_at', '>=', now()->subDays(60))))
            ->latest()->limit(400)->get()->groupBy(fn ($e) => $e->status->value);

        return [
            'columns' => collect($statuses)->map(fn (EnquiryStatus $s) => [
                'status' => $s,
                'items' => $enquiries[$s->value] ?? collect(),
                'value' => ($enquiries[$s->value] ?? collect())->sum('quote_amount'),
            ]),
            'viewUrl' => fn (Enquiry $e) => EnquiryResource::getUrl('view', ['record' => $e]),
        ];
    }
}
