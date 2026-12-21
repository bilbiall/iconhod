<?php

namespace App\Filament\Resources\PostCategories\Pages;

use App\Filament\Resources\PostCategories\PostCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPostCategories extends ListRecords
{
    protected static string $resource = PostCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return static::getResource()::canCreate() && ! static::getResource()::hasPage('create') && method_exists(static::getResource(), 'getHeaderCreateAction') ? [static::getResource()::getHeaderCreateAction()] : [];
    }
}
