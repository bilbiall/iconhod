<?php

namespace App\Filament\Resources\Enquiries\RelationManagers;

use App\Models\EnquiryNote;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NotesRelationManager extends RelationManager
{
    protected static string $relationship = 'notes';

    protected static ?string $title = 'Activity & notes';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([Textarea::make('note')->required()->rows(3)->columnSpanFull()]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->columns([
                TextColumn::make('type')->badge()->label('')
                    ->icon(fn (string $state) => match ($state) { 'status' => Heroicon::OutlinedArrowPath, 'email' => Heroicon::OutlinedEnvelope, 'system' => Heroicon::OutlinedCog6Tooth, default => Heroicon::OutlinedChatBubbleLeftEllipsis })
                    ->color(fn (string $state) => match ($state) { 'status' => 'primary', 'system' => 'gray', 'email' => 'info', default => 'success' }),
                TextColumn::make('note')->wrap()->description(fn (EnquiryNote $r) => ($r->user?->name ?? 'System').' · '.$r->created_at->format('j M Y, H:i')),
            ])
            ->headerActions([
                CreateAction::make()->label('Add note')->mutateDataUsing(fn (array $data) => $data + ['user_id' => auth()->id(), 'type' => 'note']),
            ])
            ->recordActions([DeleteAction::make()->visible(fn (EnquiryNote $r) => $r->type === 'note')]);
    }
}
