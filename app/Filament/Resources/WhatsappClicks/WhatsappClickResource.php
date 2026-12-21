<?php

namespace App\Filament\Resources\WhatsappClicks;

use App\Filament\Concerns\RestrictedByRole;
use App\Models\WhatsappClick;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class WhatsappClickResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['sales'];

    protected static ?string $model = WhatsappClick::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCursorArrowRays;

    protected static string|UnitEnum|null $navigationGroup = 'Leads';

    protected static ?string $navigationLabel = 'WhatsApp clicks';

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
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime('j M, H:i')->sortable()->description(fn (WhatsappClick $r) => $r->created_at->diffForHumans()),
                TextColumn::make('source')->label('Button')->badge()->color('gray')->formatStateUsing(fn ($state) => str($state)->replace('-', ' ')->title()),
                TextColumn::make('service.nav_title')->label('Service')->placeholder('General'),
                TextColumn::make('project.title')->label('Project')->placeholder('—')->toggleable(),
                TextColumn::make('device')->badge()->color(fn ($state) => $state === 'mobile' ? 'success' : 'info'),
                TextColumn::make('utm_source')->label('Campaign')->placeholder('—'),
                TextColumn::make('referrer')->label('Came from')->formatStateUsing(fn ($state) => parse_url((string) $state, PHP_URL_HOST) ?: $state)->placeholder('Direct')->toggleable(),
                TextColumn::make('page_url')->label('Page')->formatStateUsing(fn ($state) => parse_url((string) $state, PHP_URL_PATH) ?: '/')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('service_id')->relationship('service', 'title')->label('Service'),
                SelectFilter::make('source')->options(fn () => WhatsappClick::query()->distinct()->pluck('source', 'source')->filter()),
                SelectFilter::make('device')->options(['mobile' => 'Mobile', 'desktop' => 'Desktop', 'tablet' => 'Tablet']),
                Filter::make('created_at')->schema([DatePicker::make('from'), DatePicker::make('until')])
                    ->query(fn (Builder $q, array $data) => $q
                        ->when($data['from'], fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'], fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListWhatsappClicks::route('/')];
    }
}
