<?php

namespace App\Filament\Pages\Settings;

use App\Settings\LeadSettings;
use BackedEnum;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageLeads extends BaseSettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFunnel;

    protected static ?string $navigationLabel = 'Leads & forms';

    protected static ?string $title = 'Leads & forms';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'settings/leads';

    protected static string $settings = LeadSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Notifications')->schema([
                TagsInput::make('notification_emails')->label('Email new enquiries to')->placeholder('Type an email and press Enter')
                    ->nestedRecursiveRules(['email'])
                    ->helperText('These addresses also get the 8:00am daily summary.'),
            ]),
            Section::make('Quote form options')->columns(2)->schema([
                KeyValue::make('budget_ranges')->keyLabel('Code')->valueLabel('Shown to visitors')->reorderable()->required(),
                KeyValue::make('timelines')->keyLabel('Code')->valueLabel('Shown to visitors')->reorderable()->required(),
            ]),
            Section::make('Lead tools')->columns(2)->schema([
                Toggle::make('exit_intent')->label('Exit prompt')->helperText('A gentle WhatsApp prompt when a desktop visitor moves to leave (max once per visit).'),
                Toggle::make('newsletter_signup')->label('Newsletter sign-up in footer'),
            ]),
        ]);
    }
}
