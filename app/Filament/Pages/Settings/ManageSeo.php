<?php

namespace App\Filament\Pages\Settings;

use App\Settings\SeoSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSeo extends BaseSettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static ?string $navigationLabel = 'SEO & analytics';

    protected static ?string $title = 'SEO & analytics';

    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'settings/seo-analytics';

    protected static string $settings = SeoSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Google Analytics 4')
                ->description('Paste your GA4 Measurement ID to track visitors in Google Analytics. Find it in GA: Admin > Data streams > your website stream.')
                ->schema([
                    TextInput::make('ga4_measurement_id')->label('Measurement ID')->placeholder('G-XXXXXXXXXX')
                        ->regex('/^G-[A-Z0-9]{4,15}$/')->validationMessages(['regex' => 'GA4 IDs look like G-ABC123XYZ.'])
                        ->helperText('WhatsApp clicks, quote-form submissions and newsletter sign-ups are sent to GA4 as events (whatsapp_click, generate_lead, sign_up), so you can mark them as key events.'),
                ]),
            Section::make('Other tracking')->columns(2)->schema([
                TextInput::make('meta_pixel_id')->label('Meta (Facebook) Pixel ID')->numeric()->helperText('Optional. For Instagram and Facebook ads.'),
                TextInput::make('search_console_verification')->label('Google Search Console code')
                    ->helperText('Only the content="..." value of the HTML tag method.'),
                Toggle::make('track_page_views')->label('Built-in visitor stats')->columnSpanFull()
                    ->helperText('Counts visits for the admin dashboard without cookies (no raw IP addresses stored). Works even without Google Analytics.'),
            ]),
            Section::make('Search defaults')->columns(2)->schema([
                TextInput::make('default_meta_title')->maxLength(70),
                Textarea::make('default_meta_description')->rows(2)->maxLength(300),
                FileUpload::make('og_image')->label('Social share image')->image()->disk('public')->directory('settings')
                    ->helperText('1200×630. Shown when a link to the site is shared on WhatsApp or social media.'),
            ]),
        ]);
    }
}
