<?php

namespace App\Filament\Resources\Newsletters\Pages;

use App\Filament\Resources\Newsletters\NewsletterResource;
use App\Filament\Resources\Newsletters\Pages\Concerns\NewsletterEditor;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsletter extends CreateRecord
{
    use NewsletterEditor;

    protected static string $resource = NewsletterResource::class;

    /** Open the template gallery as soon as the page loads */
    public $defaultAction = 'templates';

    protected function getHeaderActions(): array
    {
        return [$this->templatesAction(), $this->fullPreviewAction()];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data + ['created_by' => auth()->id(), 'status' => 'draft'];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
