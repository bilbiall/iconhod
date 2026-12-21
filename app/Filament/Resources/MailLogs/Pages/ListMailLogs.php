<?php

namespace App\Filament\Resources\MailLogs\Pages;

use App\Filament\Resources\MailLogs\MailLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMailLogs extends ListRecords
{
    protected static string $resource = MailLogResource::class;

    protected function getHeaderActions(): array
    {
        return static::getResource()::canCreate() && ! static::getResource()::hasPage('create') && method_exists(static::getResource(), 'getHeaderCreateAction') ? [static::getResource()::getHeaderCreateAction()] : [];
    }
}
