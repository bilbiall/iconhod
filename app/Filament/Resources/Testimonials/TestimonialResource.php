<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->description('Only add real reviews from real clients, with their permission.')->schema([
                TextInput::make('client_name')->required(),
                TextInput::make('client_role')->placeholder('e.g. Homeowner, Karen'),
                Textarea::make('quote')->required()->rows(4)->columnSpanFull(),
                Select::make('rating')->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★'])->default(5)->required(),
                Select::make('project_id')->relationship('project', 'title')->searchable()->preload(),
                SpatieMediaLibraryFileUpload::make('photo')->collection('photo')->image()->avatar(),
                Toggle::make('is_published')->label('Published'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')->defaultSort('sort_order')
            ->columns([
                TextColumn::make('client_name')->weight('bold')->description(fn (Testimonial $r) => $r->client_role),
                TextColumn::make('quote')->limit(80)->wrap(),
                TextColumn::make('rating')->formatStateUsing(fn ($state) => str_repeat('★', (int) $state))->color('primary'),
                ToggleColumn::make('is_published')->label('Published'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
