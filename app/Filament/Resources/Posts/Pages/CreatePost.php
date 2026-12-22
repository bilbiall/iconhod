<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\Pages\Concerns\PostTemplatesAction;
use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use PostTemplatesAction;

    protected static string $resource = PostResource::class;

    /** Open the template gallery as soon as the page loads */
    public $defaultAction = 'templates';

    protected function getHeaderActions(): array
    {
        return [$this->templatesAction()];
    }
}
