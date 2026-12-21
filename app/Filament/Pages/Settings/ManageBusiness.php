<?php

namespace App\Filament\Pages\Settings;

use App\Settings\ContactSettings;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageBusiness extends BaseSettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $navigationLabel = 'Business & contact';

    protected static ?string $title = 'Business & contact';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'settings/business';

    protected static string $settings = ContactSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('WhatsApp & phone')->columns(2)->description('Every "Chat on WhatsApp" button on the site uses this number.')->schema([
                TextInput::make('whatsapp_number')->label('WhatsApp number')->required()->prefix('+')
                    ->regex('/^254[17]\d{8}$/')->helperText('Country code first, no spaces or +: e.g. 254712345678')
                    ->validationMessages(['regex' => 'Use the format 2547XXXXXXXX or 2541XXXXXXXX.']),
                TextInput::make('phone')->label('Phone (as displayed)')->required()->placeholder('+254 712 345 678'),
                TextInput::make('email')->email()->required(),
            ]),
            Section::make('Office')->columns(2)->schema([
                Textarea::make('address')->rows(2)->required(),
                TextInput::make('map_query')->label('Google Maps search')->helperText('What to search on Google Maps for the contact page map, e.g. "ICONHOD, Nairobi".'),
                Repeater::make('working_hours')->columnSpanFull()->columns(2)->schema([
                    TextInput::make('days')->required(),
                    TextInput::make('hours')->required(),
                ])->addActionLabel('Add row')->reorderable(),
            ]),
        ]);
    }
}
