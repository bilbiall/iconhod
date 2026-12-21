<?php

namespace App\Filament\Pages\Settings;

use App\Settings\SocialSettings;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSocial extends BaseSettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static ?string $navigationLabel = 'Social media';

    protected static ?string $title = 'Social media';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'settings/social';

    protected static string $settings = SocialSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->description('Full profile links. Leave a field empty to hide that icon.')->schema([
                TextInput::make('instagram')->url()->prefixIcon(Heroicon::OutlinedCamera),
                TextInput::make('instagram_handle')->prefix('@')->helperText('Shown on the home page Instagram section.'),
                TextInput::make('tiktok')->url(),
                TextInput::make('youtube')->url(),
                TextInput::make('facebook')->url(),
                TextInput::make('linkedin')->url(),
            ]),
        ]);
    }
}
