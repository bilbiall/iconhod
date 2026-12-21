<?php

namespace App\Filament\Pages\Settings;

use App\Settings\HomeSettings;
use App\Support\YouTube;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageHome extends BaseSettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'Home page';

    protected static ?string $title = 'Home page';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'settings/home-page';

    protected static string $settings = HomeSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Hero')->columns(2)->schema([
                TextInput::make('eyebrow')->required(),
                Textarea::make('headline')->required()->rows(2)->helperText('Keep it short: 4 to 8 words.'),
                Textarea::make('subtext')->rows(2)->columnSpanFull(),
                FileUpload::make('hero_image')->image()->disk('public')->directory('settings')->imageEditor()
                    ->helperText('Large landscape photo, at least 2000px wide. Leave empty to use the default.'),
                TextInput::make('hero_video')->label('Background video (YouTube link, optional)')
                    ->helperText('Plays in the on-site viewer when visitors press "Watch the film".')
                    ->rule(fn () => fn ($attr, $value, $fail) => $value && ! YouTube::id($value) ? $fail('That does not look like a YouTube link.') : null),
            ]),
            Section::make('Numbers')->description('Only add real, verifiable numbers. The section hides when this is empty.')->schema([
                Repeater::make('stats')->hiddenLabel()->columns(3)->maxItems(4)->schema([
                    TextInput::make('value')->numeric()->required(),
                    TextInput::make('suffix')->placeholder('+'),
                    TextInput::make('label')->required()->placeholder('Projects delivered'),
                ])->addActionLabel('Add number')->defaultItems(0)->reorderable(),
            ]),
            Section::make('Sections')->columns(3)->schema([
                Toggle::make('show_testimonials')->helperText('Only shows when there are published testimonials.'),
                Toggle::make('show_videos'),
                Toggle::make('show_blog'),
            ]),
        ]);
    }
}
