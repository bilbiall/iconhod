<?php

namespace App\Filament\Resources\Users;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use UnitEnum;

class UserResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = []; // super admins only

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Users & roles';

    protected static ?int $navigationSort = 90;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('name')->required(),
                TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                TextInput::make('phone')->tel(),
                Select::make('roles')->relationship('roles', 'name')->multiple()->preload()->required()
                    ->getOptionLabelFromRecordUsing(fn ($record) => User::ROLES[$record->name] ?? $record->name)
                    ->helperText('Super Admin: everything. Sales: enquiries & WhatsApp clicks. Editor: website content & newsletters.'),
                TextInput::make('password')->password()->revealable()
                    ->rule(Password::min(10)->letters()->numbers())
                    ->dehydrated(fn ($state) => filled($state))->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->required(fn (string $operation) => $operation === 'create')
                    ->helperText(fn (string $operation) => $operation === 'edit' ? 'Leave empty to keep the current password.' : null),
                Toggle::make('is_active')->label('Can sign in')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->weight('bold')->searchable()->description(fn (User $r) => $r->email),
            TextColumn::make('roles.name')->badge()->formatStateUsing(fn ($state) => User::ROLES[$state] ?? $state),
            ToggleColumn::make('is_active')->label('Active')->disabled(fn (User $r) => $r->is(auth()->user())),
            TextColumn::make('created_at')->since()->label('Added'),
        ])->recordActions([
            EditAction::make(),
            DeleteAction::make()->hidden(fn (User $r) => $r->is(auth()->user())),
        ]);
    }

    public static function canDelete(Model $record): bool
    {
        return static::allowed() && ! $record->is(auth()->user());
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
