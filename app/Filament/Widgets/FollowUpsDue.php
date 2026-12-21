<?php

namespace App\Filament\Widgets;

use App\Enums\EnquiryStatus;
use App\Filament\Resources\Enquiries\EnquiryActions;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class FollowUpsDue extends TableWidget
{
    use WidgetAccess;

    protected static array $roles = ['sales'];

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Needs attention')
            ->description('New enquiries not yet contacted, and follow-ups due today or overdue.')
            ->query(fn () => Enquiry::query()->with('service')
                ->where(fn ($q) => $q->where('status', EnquiryStatus::New)
                    ->orWhere(fn ($q) => $q->whereNotNull('follow_up_at')->where('follow_up_at', '<=', now()->endOfDay())
                        ->whereNotIn('status', [EnquiryStatus::Won, EnquiryStatus::Lost, EnquiryStatus::Spam])))
                ->orderByRaw('coalesce(follow_up_at, created_at) asc'))
            ->paginated([5, 10, 25])->defaultPaginationPageOption(5)
            ->recordUrl(fn (Enquiry $record) => EnquiryResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('All caught up')->emptyStateIcon('heroicon-o-check-badge')
            ->columns([
                TextColumn::make('name')->weight('bold')->description(fn (Enquiry $record) => $record->reference.' · '.$record->location),
                TextColumn::make('service.nav_title')->label('Service')->badge()->color('gray'),
                TextColumn::make('status')->badge(),
                TextColumn::make('due')->label('Why')->state(fn (Enquiry $record) => $record->follow_up_at
                    ? 'Follow-up '.($record->follow_up_at->isPast() ? 'overdue · ' : 'today · ').$record->follow_up_at->format('j M H:i')
                    : 'New · '.$record->created_at->diffForHumans())
                    ->color(fn (Enquiry $record) => $record->follow_up_at?->isPast() || $record->created_at->lt(now()->subDay()) ? 'danger' : 'warning'),
            ])
            ->recordActions([EnquiryActions::whatsapp()->iconButton(), EnquiryActions::status()->iconButton()]);
    }
}
