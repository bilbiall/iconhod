<?php

namespace App\Filament\Resources\Subscribers;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\Subscriber;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class SubscriberResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['editor'];

    protected static ?string $model = Subscriber::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Newsletter';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'email';

    public const STATUSES = ['subscribed' => 'Subscribed', 'unsubscribed' => 'Unsubscribed', 'bounced' => 'Bounced'];

    public static function getNavigationBadge(): ?string
    {
        return (string) Subscriber::subscribed()->count();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('name'),
            Select::make('status')->options(self::STATUSES)->default('subscribed')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')->searchable()->weight('bold')->description(fn (Subscriber $record) => $record->name),
                TextColumn::make('status')->badge()->color(fn ($state) => match ($state) { 'subscribed' => 'success', 'unsubscribed' => 'gray', default => 'danger' }),
                TextColumn::make('source')->badge()->color('gray')->placeholder('—'),
                TextColumn::make('sends_count')->counts('sends')->label('Received'),
                TextColumn::make('opened_count')->label('Opened')
                    ->counts(['sends as opened_count' => fn ($q) => $q->whereNotNull('opened_at')]),
                TextColumn::make('subscribed_at')->date('j M Y')->sortable(),
            ])
            ->filters([SelectFilter::make('status')->options(self::STATUSES)])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('unsubscribe')->icon(Heroicon::OutlinedUserMinus)->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function importAction(): Action
    {
        return Action::make('import')->label('Import list')->icon(Heroicon::OutlinedArrowUpTray)->color('gray')
            ->modalDescription('Paste one email per line, optionally "email, name". Only import people who agreed to receive your emails.')
            ->schema([Textarea::make('list')->rows(10)->required()->placeholder("jane@example.com, Jane\njohn@example.com")])
            ->action(function (array $data) {
                $added = 0;
                foreach (preg_split('/\r?\n/', $data['list']) as $line) {
                    [$email, $name] = array_pad(array_map('trim', explode(',', $line, 2)), 2, null);
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $s = Subscriber::firstOrCreate(['email' => strtolower($email)], ['name' => $name, 'source' => 'import']);
                        $added += $s->wasRecentlyCreated ? 1 : 0;
                    }
                }
                Notification::make()->title($added.' subscribers added')->success()->send();
            });
    }

    public static function getHeaderCreateAction(): Action
    {
        return CreateAction::make()->label('Add subscriber');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListSubscribers::route('/')];
    }
}
