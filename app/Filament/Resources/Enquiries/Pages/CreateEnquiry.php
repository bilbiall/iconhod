<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Filament\Resources\Enquiries\EnquiryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEnquiry extends CreateRecord
{
    protected static string $resource = EnquiryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['phone'] = preg_replace('/^(?:\+?254|0)?/', '254', preg_replace('/\s+/', '', $data['phone']));

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->notes()->create(['user_id' => auth()->id(), 'type' => 'system', 'note' => 'Enquiry added manually by '.auth()->user()->name.'.']);
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->record]);
    }
}
