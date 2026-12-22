<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\Post;
use App\Models\Project;
use App\Support\PostTemplates;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Builder;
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
use Filament\Schemas\Components\View;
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
        // Every field refreshes the live preview when you leave it
        $text = fn (string $name) => TextInput::make($name)->live(onBlur: true);
        $area = fn (string $name) => Textarea::make($name)->live(onBlur: true);
        $photo = fn (string $name) => FileUpload::make($name)
            ->image()->disk('public')->directory('blog')->visibility('public')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(10240)
            ->automaticallyResizeImagesToWidth('2000')->automaticallyResizeImagesMode('contain')
            ->imageEditor()
            ->live();

        return $schema->columns(5)->components([
            Group::make()->columnSpan(['default' => 5, 'xl' => 3])->schema([
                Section::make()->schema([
                    TextInput::make('title')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state, $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                    $text('slug')->required()->unique(ignoreRecord: true),
                    $area('excerpt')->rows(2)->maxLength(400)->helperText('Short summary for cards and search results.'),
                    ToggleButtons::make('layout')->label('Page layout')->required()->default('classic')->inline()->live()
                        ->options(PostTemplates::layoutOptions())
                        ->icons(array_map(fn ($l) => $l['icon'], PostTemplates::layouts()))
                        ->helperText(fn (Get $get) => PostTemplates::layouts()[$get('layout') ?? 'classic']['description'] ?? null),
                ]),
                Section::make('Cover photo')->schema([
                    View::make('filament.blog.cover-preset')
                        ->visible(fn (Get $get) => blank($get('cover')) && filled($get('cover_preset'))),
                    SpatieMediaLibraryFileUpload::make('cover')->label('Your own cover photo')->collection('cover')->image()->imageEditor()->live(),
                    Select::make('cover_preset')->label('Or use a stock photo')->searchable()->allowHtml()->live()
                        ->options(fn () => collect(PostTemplates::coverOptions())->map(fn ($label, $name) => '<span style="display:flex;align-items:center;gap:.6rem"><img src="'.e(img($name, 800)).'" alt="" loading="lazy" style="width:3.5rem;height:2.2rem;object-fit:cover;border-radius:.3rem">'.e($label).'</span>')->all())
                        ->placeholder('None')
                        ->helperText('Shown as the cover until you upload one above.'),
                ]),
                Builder::make('content')->label('Article')->required()->live()
                    ->addActionLabel('Add block')->addBetweenActionLabel('Insert block here')
                    ->collapsible()->cloneable()->reorderableWithButtons()->blockNumbers(false)->blockPickerColumns(3)
                    ->helperText('Build the article from blocks. Drag to reorder, use the arrows on each block, or insert a new block between two others.')
                    ->blocks([
                        Block::make('text')->label('Text')->icon(Heroicon::OutlinedBars3BottomLeft)
                            ->label(fn (?array $state) => filled($state['heading'] ?? null) ? 'Text · '.$state['heading'] : 'Text')
                            ->schema([
                                $text('heading')->label('Section heading (optional)')
                                    ->helperText('In the Guide layout, each section heading becomes a numbered step.'),
                                RichEditor::make('content')->live(onBlur: true)->hiddenLabel()->required()
                                    ->toolbarButtons([['bold', 'italic', 'underline', 'link'], ['h2', 'h3', 'blockquote'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
                            ]),
                        Block::make('image')->label('Photo')->icon(Heroicon::OutlinedPhoto)->schema([
                            $photo('image')->required()->hiddenLabel(),
                            Grid::make(['default' => 1, 'md' => 3])->schema([
                                $text('caption')->columnSpan(['md' => 2]),
                                ToggleButtons::make('size')->live()->label('Width')->inline()->default('column')
                                    ->options(['column' => 'Text width', 'wide' => 'Wide'])
                                    ->helperText('Wide breaks out of the text in the Feature and Project story layouts.'),
                            ]),
                        ]),
                        Block::make('gallery')->label('Gallery')->icon(Heroicon::OutlinedSquares2x2)->schema([
                            $photo('images')->multiple()->reorderable()->panelLayout('grid')->maxFiles(24)->required()->hiddenLabel()
                                ->helperText('Drag to reorder. The photos open full screen when clicked.'),
                            Grid::make(['default' => 1, 'md' => 3])->schema([
                                $text('caption')->columnSpan(['md' => 2]),
                                ToggleButtons::make('style')->live()->inline()->default('mosaic')
                                    ->options(['mosaic' => 'Mosaic', 'grid' => 'Even grid']),
                            ]),
                        ]),
                        Block::make('before_after')->label('Before & after')->icon(Heroicon::OutlinedArrowsRightLeft)->schema([
                            Grid::make(2)->schema([
                                $photo('before')->required(),
                                $photo('after')->required(),
                                $text('before_label')->default('Before'),
                                $text('after_label')->default('After'),
                            ]),
                            $text('caption')->helperText('Readers drag a handle across the photo to compare. Use two photos taken from the same spot.'),
                        ]),
                        Block::make('quote')->label('Quote')->icon(Heroicon::OutlinedChatBubbleBottomCenterText)->schema([
                            $area('text')->required()->rows(2),
                            $text('author'),
                        ]),
                        Block::make('facts')->label('Key facts')->icon(Heroicon::OutlinedListBullet)->schema([
                            $text('heading')->default('At a glance'),
                            Repeater::make('items')->live()->hiddenLabel()->required()->defaultItems(3)->addActionLabel('Add fact')
                                ->schema([$text('label')->required()->placeholder('e.g. Location'), $text('value')->required()->placeholder('e.g. Karen, Nairobi')])
                                ->columns(2)->reorderableWithButtons(),
                        ]),
                        Block::make('callout')->label('Tip box')->icon(Heroicon::OutlinedLightBulb)->schema([
                            Grid::make(['default' => 1, 'md' => 3])->schema([
                                $text('title')->columnSpan(['md' => 2]),
                                ToggleButtons::make('style')->live()->inline()->default('tip')->options(['tip' => 'Tip (gold)', 'note' => 'Note (plain)']),
                            ]),
                            $area('text')->required()->rows(2),
                        ]),
                        Block::make('video')->label('YouTube video')->icon(Heroicon::OutlinedPlayCircle)->schema([
                            $text('url')->label('YouTube link')->required()->url()
                                ->rule(fn () => fn ($attr, $value, $fail) => \App\Support\YouTube::id($value) ? null : $fail('Paste a YouTube video link.')),
                            $text('caption')->label('Title'),
                        ]),
                        Block::make('projects')->label('Project cards')->icon(Heroicon::OutlinedBuildingOffice2)->schema([
                            $text('heading')->default('Recent work'),
                            Select::make('project_ids')->live()->label('Projects')->multiple()->required()->maxItems(4)
                                ->options(fn () => Project::published()->orderBy('sort_order')->pluck('title', 'id')),
                        ]),
                        Block::make('cta')->label('WhatsApp box')->icon(Heroicon::OutlinedSparkles)->schema([
                            $text('heading')->required()->default('Planning a project like this?'),
                            $text('text')->default('Send us your idea on WhatsApp and get honest advice and a free quotation.'),
                            $text('label')->label('Button text')->default('Chat on WhatsApp'),
                        ]),
                        Block::make('divider')->label('Gold divider')->icon(Heroicon::OutlinedMinus)->schema([]),
                    ]),
                Section::make('Publishing')->columns(2)->schema([
                    Select::make('post_category_id')->live()->relationship('category', 'name')->label('Category')
                        ->createOptionForm([$text('name')->required()])->searchable()->preload(),
                    Select::make('author_id')->live()->relationship('author', 'name')->default(fn () => auth()->id()),
                    Toggle::make('is_published')->label('Published')->inline(false),
                    DateTimePicker::make('published_at')->live(onBlur: true)->native(false)->helperText('A future date schedules the post.'),
                    $text('meta_title')->columnSpanFull()->maxLength(70),
                    $area('meta_description')->rows(2)->columnSpanFull()->maxLength(300),
                ]),
            ]),
            View::make('filament.blog.live-preview')->columnSpan(['default' => 5, 'xl' => 2]),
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
