<?php

namespace App\Filament\Resources\Newsletters;

use App\Enums\NewsletterStatus;
use App\Filament\Concerns\RestrictedByRole;
use App\Models\Newsletter;
use App\Models\Project;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\View;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class NewsletterResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = Newsletter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelopeOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Newsletter';

    protected static ?string $navigationLabel = 'Campaigns';

    protected static ?string $modelLabel = 'campaign';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'subject';

    public static function canEdit(Model $record): bool
    {
        return static::allowed() && in_array($record->status, [NewsletterStatus::Draft, NewsletterStatus::Scheduled], true);
    }

    public static function form(Schema $schema): Schema
    {
        // Every field refreshes the live preview when you leave it
        $text = fn (string $name) => TextInput::make($name)->live(onBlur: true);
        $area = fn (string $name) => Textarea::make($name)->live(onBlur: true);
        $photo = fn (string $name, string $ratio, int $w, int $h) => FileUpload::make($name)
            ->image()->disk('public')->directory('newsletter')->visibility('public')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(8192)
            ->imageAspectRatio($ratio)->automaticallyCropImagesToAspectRatio()
            ->automaticallyResizeImagesMode('cover')
            ->automaticallyResizeImagesToWidth((string) $w)->automaticallyResizeImagesToHeight((string) $h)
            ->imageEditor()->imageEditorAspectRatioOptions([$ratio])
            ->live();

        return $schema->columns(5)->components([
            Group::make()->columnSpan(['default' => 5, 'xl' => 3])->schema([
                Section::make('Email')->schema([
                    $text('subject')->required()->maxLength(150)->helperText('Keep it short and specific: 40 to 60 characters works best.'),
                    $text('preheader')->maxLength(150)->helperText('The grey preview text shown after the subject in most inboxes.'),
                    ToggleButtons::make('template')->label('Look')->required()->default('signature')->inline()->live()
                        ->options(['signature' => 'Signature (cream)', 'noir' => 'Noir (dark)']),
                ]),
                Builder::make('content')->label('Content blocks')->required()->live()
                    ->addActionLabel('Add block')->collapsible()->cloneable()->blockNumbers(false)
                    ->blockPickerColumns(3)
                    ->blocks([
                        Block::make('hero')->label('Hero (image + headline)')->icon(Heroicon::OutlinedPhoto)->schema([
                            $photo('image', '12:7', 1200, 700)->helperText('Wide photo. It is cropped to the hero shape automatically; use the pencil to adjust.'),
                            $text('eyebrow')->placeholder('e.g. New project'),
                            $area('heading')->required()->rows(2),
                            $area('text')->rows(2),
                        ]),
                        Block::make('text')->label('Text')->icon(Heroicon::OutlinedBars3BottomLeft)->schema([
                            $text('heading'),
                            RichEditor::make('content')->required()->live(onBlur: true)
                                ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3', 'blockquote'], ['bulletList', 'orderedList']]),
                        ]),
                        Block::make('image')->label('Photo')->icon(Heroicon::OutlinedPhoto)->schema([
                            $photo('image', '3:2', 1200, 800)->required(),
                            $text('caption'),
                            $text('url')->label('Link (optional)')->url(),
                        ]),
                        Block::make('button')->icon(Heroicon::OutlinedCursorArrowRipple)->schema([
                            Grid::make(3)->schema([
                                $text('label')->required()->default('View project'),
                                $text('url')->required()->url()->default(fn () => url('/projects')),
                                Select::make('style')->options(['gold' => 'Gold', 'outline' => 'Outline'])->default('gold')->live(),
                            ]),
                        ]),
                        Block::make('projects')->label('Project cards')->icon(Heroicon::OutlinedBuildingOffice2)->schema([
                            $text('heading')->default('Recent projects'),
                            Select::make('project_ids')->label('Projects')->multiple()->required()->maxItems(4)->live()
                                ->options(fn () => Project::published()->orderBy('sort_order')->pluck('title', 'id')),
                        ]),
                        Block::make('services')->label('Services list')->icon(Heroicon::OutlinedSquares2x2)->schema([
                            $text('heading')->default('What we do'),
                            Select::make('service_ids')->label('Services')->multiple()->required()->live()
                                ->options(fn () => Service::orderBy('sort_order')->pluck('title', 'id')),
                        ]),
                        Block::make('quote')->label('Quote')->icon(Heroicon::OutlinedChatBubbleBottomCenterText)->schema([
                            $area('text')->required()->rows(2),
                            $text('author'),
                        ]),
                        Block::make('divider')->label('Gold divider')->icon(Heroicon::OutlinedMinus)->schema([]),
                        Block::make('cta')->label('Call to action (WhatsApp)')->icon(Heroicon::OutlinedSparkles)->schema([
                            $text('heading')->default('Ready to build your dream space?'),
                            $text('text'),
                            $text('label')->default('Get a quote on WhatsApp'),
                        ]),
                    ]),
            ]),
            View::make('filament.newsletter.live-preview')->columnSpan(['default' => 5, 'xl' => 2]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (Newsletter $record) => static::canEdit($record) ? static::getUrl('edit', ['record' => $record]) : static::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('subject')->searchable()->weight('bold')->wrap()->description(fn (Newsletter $record) => $record->preheader),
                TextColumn::make('status')->badge(),
                TextColumn::make('recipients_count')->label('Sent to')->numeric(),
                TextColumn::make('open_rate')->label('Opened')->state(fn (Newsletter $record) => $record->recipients_count ? $record->stats()['open_rate'].'%' : '—'),
                TextColumn::make('click_rate')->label('Clicked')->state(fn (Newsletter $record) => $record->recipients_count ? $record->stats()['click_rate'].'%' : '—'),
                TextColumn::make('date')->label('Date')->state(fn (Newsletter $record) => $record->sent_at ?? $record->scheduled_at ?? $record->updated_at)->dateTime('j M Y, H:i'),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('Stats'), EditAction::make(),
                    NewsletterActions::preview(), NewsletterActions::test(), NewsletterActions::duplicate(),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\SendsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletters::route('/'),
            'create' => Pages\CreateNewsletter::route('/create'),
            'view' => Pages\ViewNewsletter::route('/{record}'),
            'edit' => Pages\EditNewsletter::route('/{record}/edit'),
        ];
    }
}
