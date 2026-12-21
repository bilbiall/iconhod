<?php

namespace App\Filament\Resources\Services;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ServiceResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public const ICONS = [
        'compass' => 'Compass (design)', 'crane' => 'Crane (construction)', 'lamp' => 'Lamp (interiors)', 'layout' => 'Layout (fit-out)',
        'cabinet' => 'Cabinet (kitchens)', 'window' => 'Window (aluminium)', 'ceiling' => 'Ceiling (gypsum)', 'container' => 'Container',
        'cube' => 'Cube (modular)', 'chair' => 'Chair (furniture)', 'home-key' => 'Home', 'ruler' => 'Ruler', 'gem' => 'Gem',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Tabs::make()->columnSpan(2)->tabs([
                Tab::make('Content')->schema([
                    Grid::make(2)->schema([
                        TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255)->helperText('Used in the web address: /services/your-slug'),
                        TextInput::make('nav_title')->label('Short name')->helperText('Shown in menus and cards, e.g. "Fit-Outs"')->maxLength(60),
                        Select::make('icon')->options(self::ICONS)->required()->default('compass'),
                    ]),
                    Textarea::make('short_description')->required()->maxLength(300)->rows(2)->helperText('One line, shown on cards and lists.'),
                    Textarea::make('intro')->rows(3)->helperText('A short paragraph for the top of the service page.'),
                    RichEditor::make('body')->label('Full description')->columnSpanFull(),
                    Repeater::make('included_items')->label("What's included")->simple(TextInput::make('item')->required())
                        ->reorderable()->addActionLabel('Add item')->defaultItems(0)->grid(2),
                ]),
                Tab::make('FAQs')->schema([
                    Repeater::make('faqs')->relationship()->orderColumn('sort_order')->schema([
                        TextInput::make('question')->required(),
                        Textarea::make('answer')->required()->rows(3),
                    ])->itemLabel(fn (array $state) => $state['question'] ?? null)->collapsible()->addActionLabel('Add question'),
                ]),
                Tab::make('WhatsApp & SEO')->schema([
                    Textarea::make('whatsapp_message_template')->rows(3)
                        ->default("Hello ICONHOD, I'm interested in {service}. I'd like to get a quotation. My location is: ")
                        ->helperText('Preset message when someone taps "Enquire". {service} is replaced with this service name.'),
                    TextInput::make('meta_title')->maxLength(70)->helperText('Leave empty to use "{Title} in Kenya | ICONHOD".'),
                    Textarea::make('meta_description')->maxLength(300)->rows(2),
                ]),
            ]),
            Section::make('Images & visibility')->columnSpan(1)->schema([
                SpatieMediaLibraryFileUpload::make('image')->collection('image')->label('Card image')->image()->imageEditor()
                    ->helperText('Shown on the home page service cards (portrait works best).'),
                SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->label('Cover image')->image()->imageEditor(),
                SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->multiple()->reorderable()->image()->maxFiles(12),
                Toggle::make('is_active')->label('Visible on site')->default(true),
                Toggle::make('is_featured')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->collection('image')->conversion('thumb')->square()->label(''),
                TextColumn::make('sort_order')->label('#')->formatStateUsing(fn ($state) => str_pad((string) $state, 2, '0', STR_PAD_LEFT)),
                TextColumn::make('title')->searchable()->weight('bold')->description(fn (Service $r) => $r->short_description),
                TextColumn::make('enquiries_count')->counts('enquiries')->label('Enquiries')->badge()->color('primary'),
                TextColumn::make('whatsapp_clicks_count')->counts('whatsappClicks')->label('WA clicks')->badge()->color('success'),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
