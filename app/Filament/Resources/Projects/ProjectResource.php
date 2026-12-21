<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\Project;
use App\Support\YouTube;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use UnitEnum;

class ProjectResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Tabs::make()->columnSpan(2)->tabs([
                Tab::make('Project')->schema([
                    Grid::make(2)->schema([
                        TextInput::make('title')->required()->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true),
                        Select::make('service_id')->relationship('service', 'title')->label('Service / category')->searchable()->preload(),
                        TextInput::make('location')->placeholder('e.g. Karen, Nairobi'),
                        TextInput::make('year')->numeric()->minValue(1990)->maxValue(2100)->default(now()->year),
                        Select::make('client_type')->options(['residential' => 'Residential', 'commercial' => 'Commercial'])->default('residential')->required(),
                    ]),
                    Textarea::make('brief')->label('The brief')->rows(3),
                    Textarea::make('solution')->label('Our solution')->rows(3),
                    Textarea::make('result')->label('The result')->rows(3),
                ]),
                Tab::make('Gallery')->schema([
                    SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->multiple()->reorderable()->image()->maxFiles(30)
                        ->panelLayout('grid')->helperText('Drag to reorder. These open in a full-screen gallery on the project page.'),
                    Grid::make(2)->schema([
                        SpatieMediaLibraryFileUpload::make('before')->collection('before')->image()->label('Before image'),
                        SpatieMediaLibraryFileUpload::make('after')->collection('after')->image()->label('After image'),
                        TextInput::make('before_label')->default('Before')->helperText('e.g. "Before" or "Concept"'),
                        TextInput::make('after_label')->default('After')->helperText('e.g. "After" or "Completed"'),
                    ]),
                ]),
                Tab::make('Video & SEO')->schema([
                    TextInput::make('youtube_url')->label('YouTube walkthrough link')->url()->live(onBlur: true)
                        ->placeholder('https://www.youtube.com/watch?v=...')
                        ->rule(fn () => fn ($attr, $value, $fail) => $value && ! YouTube::id($value) ? $fail('That does not look like a YouTube link.') : null),
                    Text::make(fn (Get $get) => ($id = YouTube::id($get('youtube_url')))
                        ? new HtmlString('<img src="'.YouTube::thumbnail($id, 'hqdefault').'" style="max-width:320px;border-radius:6px" alt="">')
                        : 'Paste a YouTube link to see a preview. It plays inside the site, not on YouTube.'),
                    TextInput::make('meta_title')->maxLength(70),
                    Textarea::make('meta_description')->maxLength(300)->rows(2),
                ]),
            ]),
            Section::make('Publishing')->columnSpan(1)->schema([
                SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->label('Cover image'),
                Toggle::make('is_published')->label('Published'),
                Toggle::make('is_featured')->label('Feature on home page'),
                DateTimePicker::make('published_at')->label('Publish date')->native(false)->helperText('Set a future date to schedule.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->label(''),
                TextColumn::make('title')->searchable()->weight('bold')->description(fn (Project $r) => trim($r->location.' · '.$r->year, ' ·')),
                TextColumn::make('service.nav_title')->label('Service')->badge(),
                ToggleColumn::make('is_featured')->label('Featured'),
                ToggleColumn::make('is_published')->label('Published'),
                TextColumn::make('published_at')->date('j M Y')->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('service_id')->relationship('service', 'title')->label('Service'),
                TernaryFilter::make('is_published')->label('Published'),
            ])
            ->recordActions([
                Action::make('view')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->url(fn (Project $r) => route('projects.show', $r->slug))->openUrlInNewTab()->color('gray'),
                EditAction::make(), DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
