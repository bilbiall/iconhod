<?php

namespace App\Filament\Resources\Newsletters\RelationManagers;

use App\Models\NewsletterSend;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SendsRelationManager extends RelationManager
{
    protected static string $relationship = 'sends';

    protected static ?string $title = 'Recipients';

    public function table(Table $table): Table
    {
        return $table
            ->poll('15s')
            ->defaultSort('sent_at', 'desc')
            ->columns([
                TextColumn::make('subscriber.email')->label('Email')->searchable()->description(fn (NewsletterSend $record) => $record->subscriber?->name),
                TextColumn::make('status')->badge()->color(fn ($state) => match ($state) { 'sent' => 'success', 'failed' => 'danger', default => 'gray' })
                    ->tooltip(fn (NewsletterSend $record) => $record->error),
                TextColumn::make('sent_at')->dateTime('j M, H:i')->placeholder('—'),
                TextColumn::make('opened_at')->label('Opened')->since()->placeholder('Not yet')
                    ->description(fn (NewsletterSend $record) => $record->open_count > 1 ? $record->open_count.' opens' : null),
                TextColumn::make('clicked_at')->label('Clicked')->since()->placeholder('—')
                    ->description(fn (NewsletterSend $record) => $record->click_count ? $record->click_count.' clicks' : null),
            ])
            ->filters([
                SelectFilter::make('status')->options(['queued' => 'Queued', 'sent' => 'Sent', 'failed' => 'Failed']),
                Filter::make('opened')->query(fn (Builder $q) => $q->whereNotNull('opened_at')),
                Filter::make('clicked')->query(fn (Builder $q) => $q->whereNotNull('clicked_at')),
                Filter::make('not_opened')->label('Not opened')->query(fn (Builder $q) => $q->where('status', 'sent')->whereNull('opened_at')),
            ]);
    }
}
