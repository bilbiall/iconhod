<?php

namespace App\Filament\Resources\Newsletters\Pages;

use App\Filament\Resources\Newsletters\NewsletterActions;
use App\Filament\Resources\Newsletters\NewsletterResource;
use App\Filament\Widgets\NewsletterStats;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNewsletter extends ViewRecord
{
    protected static string $resource = NewsletterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            NewsletterActions::preview(), NewsletterActions::test(), NewsletterActions::duplicate(),
            NewsletterActions::send(), EditAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [NewsletterStats::make(['record' => $this->record])];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    /** Stats and the recipient list are enough here: no form */
    public function hasInfolist(): bool
    {
        return false;
    }
}
