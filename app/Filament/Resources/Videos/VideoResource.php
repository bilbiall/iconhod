<?php

namespace App\Filament\Resources\Videos;

use App\Enums\VideoCategory;
use App\Filament\Concerns\RestrictedByRole;
use App\Models\Video;
use App\Support\YouTube;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use UnitEnum;

class VideoResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = Video::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlayCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Video')->columnSpan(2)->schema([
                TextInput::make('youtube_url')->label('YouTube link')->required()->live(onBlur: true)
                    ->placeholder('https://www.youtube.com/watch?v=... or https://youtu.be/...')
                    ->helperText('Paste any YouTube link (watch, youtu.be, Shorts or embed). Visitors watch it in a viewer on the site, without leaving for YouTube.')
                    ->rule(fn () => fn ($attr, $value, $fail) => ! YouTube::id($value) ? $fail('That does not look like a YouTube link.') : null),
                Text::make(fn (Get $get) => ($id = YouTube::id($get('youtube_url')))
                    ? new HtmlString('<div style="display:flex;gap:16px;align-items:center"><img src="'.YouTube::thumbnail($id, 'hqdefault').'" style="width:280px;border-radius:6px" alt=""><span>Video ID: <code>'.e($id).'</code></span></div>')
                    : ''),
                TextInput::make('title')->required()->maxLength(255),
                Textarea::make('description')->rows(3),
            ]),
            Section::make('Settings')->columnSpan(1)->schema([
                Select::make('category')->options(VideoCategory::class)->required()->default(VideoCategory::ProjectTours),
                Select::make('project_id')->relationship('project', 'title')->label('Related project')->searchable()->preload(),
                Toggle::make('is_published')->label('Published')->default(true),
                Toggle::make('is_featured')->label('Featured (large on home page)'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('youtube_id')->label('')->state(fn (Video $r) => $r->has_video ? YouTube::thumbnail($r->youtube_id, 'mqdefault') : null)->width(120)->height(68),
                TextColumn::make('title')->searchable()->weight('bold')->description(fn (Video $r) => $r->has_video ? $r->youtube_id : 'Placeholder: add a real YouTube link'),
                TextColumn::make('category')->badge(),
                ToggleColumn::make('is_featured')->label('Featured'),
                ToggleColumn::make('is_published')->label('Published'),
            ])
            ->filters([SelectFilter::make('category')->options(VideoCategory::class)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVideos::route('/'),
            'create' => Pages\CreateVideo::route('/create'),
            'edit' => Pages\EditVideo::route('/{record}/edit'),
        ];
    }
}
