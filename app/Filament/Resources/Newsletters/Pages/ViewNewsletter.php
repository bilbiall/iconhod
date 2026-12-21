<?php

namespace App\Filament\Resources\Newsletters\Pages;

use App\Filament\Resources\Newsletters\NewsletterActions;
use App\Filament\Resources\Newsletters\NewsletterResource;
use App\Filament\Widgets\NewsletterStats;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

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

    /** The resource form carries the live-preview panel, which only the create/edit pages support */
    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([$this->getRelationManagersContentComponent()]);
    }
}
