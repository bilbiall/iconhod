<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\Post;
use App\Support\PostTemplates;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Blog posts';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make()->columnSpan(2)->schema([
                TextInput::make('title')->required()->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Textarea::make('excerpt')->rows(2)->maxLength(400)->helperText('Short summary for cards and search results.'),
                ToggleButtons::make('layout')->label('Page layout')->required()->default('classic')->inline()->live()
                    ->options(PostTemplates::layoutOptions())
                    ->icons(array_map(fn ($l) => $l['icon'], PostTemplates::layouts()))
                    ->helperText(fn (Get $get) => PostTemplates::layouts()[$get('layout') ?? 'classic']['description'] ?? null),
                RichEditor::make('body')->required()
                    ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('blog')
                    ->helperText('Tip: use "Heading 2" for each section. In the Guide layout every Heading 2 becomes a numbered step in the contents list.'),
            ]),
            Section::make('Gallery')->columnSpan(2)
                ->description('Shown below the article in the Project story layout. The photos open full screen.')
                ->visible(fn (Get $get) => $get('layout') === 'gallery')
                ->schema([
                    SpatieMediaLibraryFileUpload::make('gallery')->hiddenLabel()->collection('gallery')->multiple()->reorderable()->image()->maxFiles(30)
                        ->panelLayout('grid')->helperText('Drag to reorder. The first photo shows large.'),
                ]),
            Section::make('Publishing')->columnSpan(1)->schema([
                SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor(),
                Select::make('post_category_id')->relationship('category', 'name')->label('Category')
                    ->createOptionForm([TextInput::make('name')->required()])->searchable()->preload(),
                Select::make('author_id')->relationship('author', 'name')->default(fn () => auth()->id()),
                Toggle::make('is_published')->label('Published'),
                DateTimePicker::make('published_at')->native(false)->helperText('A future date schedules the post.'),
                TextInput::make('meta_title')->maxLength(70),
                Textarea::make('meta_description')->rows(2)->maxLength(300),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->label(''),
                TextColumn::make('title')->searchable()->weight('bold')->wrap()->description(fn (Post $r) => $r->reading_time.' min read'),
                TextColumn::make('layout')->label('Layout')->badge()->color('gray')
                    ->formatStateUsing(fn (?string $state) => PostTemplates::layoutOptions()[$state] ?? 'Classic'),
                TextColumn::make('category.name')->badge(),
                TextColumn::make('author.name'),
                ToggleColumn::make('is_published')->label('Published'),
                TextColumn::make('published_at')->date('j M Y')->sortable(),
            ])
            ->filters([SelectFilter::make('post_category_id')->relationship('category', 'name')->label('Category')])
            ->recordActions([
                Action::make('preview')->icon(Heroicon::OutlinedEye)->color('gray')->url(fn (Post $r) => route('blog.show', $r->slug))->openUrlInNewTab(),
                EditAction::make(), DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
