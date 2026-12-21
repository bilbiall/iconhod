<?php

namespace App\Filament\Resources\PostCategories;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\PostCategory;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PostCategoryResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = PostCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Blog categories';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('slug')->unique(ignoreRecord: true)->helperText('Leave empty to generate from the name.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->weight('bold'),
            TextColumn::make('slug'),
            TextColumn::make('posts_count')->counts('posts')->label('Posts')->badge(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getHeaderCreateAction(): CreateAction
    {
        return CreateAction::make();
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListPostCategories::route('/')];
    }
}
