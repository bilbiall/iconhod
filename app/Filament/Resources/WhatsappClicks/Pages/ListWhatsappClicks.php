<?php

namespace App\Filament\Resources\WhatsappClicks\Pages;

use App\Filament\Resources\WhatsappClicks\WhatsappClickResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWhatsappClicks extends ListRecords
{
    protected static string $resource = WhatsappClickResource::class;

    protected function getHeaderActions(): array
    {
        return static::getResource()::canCreate() && ! static::getResource()::hasPage('create') && method_exists(static::getResource(), 'getHeaderCreateAction') ? [static::getResource()::getHeaderCreateAction()] : [];
    }
}
