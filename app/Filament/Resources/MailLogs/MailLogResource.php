<?php

namespace App\Filament\Resources\MailLogs;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\MailLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class MailLogResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = [];

    protected static ?string $model = MailLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;

    protected static string|UnitEnum|null $navigationGroup = 'Newsletter';

    protected static ?string $navigationLabel = 'Email log';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->poll('30s')
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime('j M, H:i')->sortable()->description(fn (MailLog $record) => $record->created_at?->diffForHumans()),
                TextColumn::make('to')->searchable(),
                TextColumn::make('subject')->searchable()->wrap()->limit(70),
                TextColumn::make('type')->badge()->color('gray')->formatStateUsing(fn ($state) => str($state ?? 'other')->replace('-', ' ')->title()),
                TextColumn::make('status')->badge()->color(fn ($state) => $state === 'sent' ? 'success' : 'danger')->tooltip(fn (MailLog $record) => $record->error),
            ])
            ->filters([
                SelectFilter::make('type')->options(fn () => MailLog::query()->distinct()->pluck('type', 'type')->filter()),
                SelectFilter::make('status')->options(['sent' => 'Sent', 'failed' => 'Failed']),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListMailLogs::route('/')];
    }
}
