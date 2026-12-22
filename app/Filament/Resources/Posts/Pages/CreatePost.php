<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\Pages\Concerns\PostTemplatesAction;
use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use PostTemplatesAction;

    protected static string $resource = PostResource::class;

    /**
     * Open the template gallery with the page itself. Not through $defaultAction: that opens it in a second
     * request, which races with the cover upload field's own request. When the upload's reply lands last, the
     * page forgets the gallery is open and "Use this template" does nothing.
     */
    public function mount(): void
    {
        parent::mount();

        $this->mountAction('templates');
    }

    protected function getHeaderActions(): array
    {
        return [$this->templatesAction(), $this->fullPreviewAction()];
    }
}
