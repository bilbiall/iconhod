<?php

namespace App\Filament\Resources\Enquiries;

use App\Enums\EnquiryStatus;
use App\Filament\Concerns\RestrictedByRole;
use App\Models\Enquiry;
use App\Models\User;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class EnquiryResource extends Resource
{
    use RestrictedByRole;

    protected static array $roles = ['sales'];

    protected static ?string $model = Enquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Leads';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getGloballySearchableAttributes(): array
    {
        return ['reference', 'name', 'phone', 'email', 'location'];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', EnquiryStatus::New)->count();

        return $count ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Client')->columnSpan(2)->columns(2)->schema([
                TextInput::make('name')->required(),
                TextInput::make('phone')->tel()->required()->helperText('Format: 2547XXXXXXXX'),
                TextInput::make('email')->email(),
                TextInput::make('location'),
                Select::make('service_id')->relationship('service', 'title')->searchable()->preload(),
                Select::make('source')->options(['form' => 'Website form', 'whatsapp' => 'WhatsApp', 'phone' => 'Phone call', 'walk-in' => 'Walk-in', 'referral' => 'Referral', 'social' => 'Social media', 'other' => 'Other'])->default('phone'),
                Select::make('budget_range')->options(fn () => (array) setting('leads.budget_ranges', [])),
                Select::make('timeline')->options(fn () => (array) setting('leads.timelines', [])),
                Textarea::make('message')->label('Project details')->rows(4)->columnSpanFull(),
            ]),
            Section::make('Pipeline')->columnSpan(1)->schema([
                Select::make('status')->options(EnquiryStatus::class)->default(EnquiryStatus::New)->required(),
                Select::make('assigned_to')->label('Assigned to')->options(fn () => User::where('is_active', true)->pluck('name', 'id')),
                TextInput::make('quote_amount')->numeric()->prefix('KES'),
                DateTimePicker::make('follow_up_at')->native(false)->seconds(false),
                TextInput::make('lost_reason'),
            ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Grid::make(1)->columnSpan(2)->schema([
                Section::make(fn (Enquiry $r) => $r->name)
                    ->description(fn (Enquiry $r) => $r->reference.' · received '.$r->created_at->format('j M Y, H:i').' ('.$r->created_at->diffForHumans().')')
                    ->headerActions([EnquiryActions::whatsapp(), EnquiryActions::call(), EnquiryActions::email()])
                    ->columns(3)->schema([
                        TextEntry::make('phone')->formatStateUsing(fn (Enquiry $r) => '+'.$r->whatsapp_phone)->copyable()->icon(Heroicon::OutlinedPhone),
                        TextEntry::make('email')->placeholder('Not given')->copyable()->icon(Heroicon::OutlinedEnvelope),
                        TextEntry::make('location')->icon(Heroicon::OutlinedMapPin),
                        TextEntry::make('service.title')->label('Service')->badge(),
                        TextEntry::make('budget_label')->label('Budget'),
                        TextEntry::make('timeline_label')->label('Timeline'),
                        TextEntry::make('message')->label('Project details')->columnSpanFull()->placeholder('No details given')->prose(),
                        SpatieMediaLibraryImageEntry::make('attachments')->collection('attachments')->label('Photos')->columnSpanFull()->imageHeight(120)
                            ->visible(fn (Enquiry $r) => $r->getMedia('attachments')->isNotEmpty()),
                    ]),
                Section::make('Where they came from')->collapsed()->columns(3)->schema([
                    TextEntry::make('source')->badge(),
                    TextEntry::make('utm_source')->label('Campaign source')->placeholder('Direct / organic'),
                    TextEntry::make('utm_campaign')->label('Campaign')->placeholder('—'),
                    TextEntry::make('page_url')->label('Submitted from')->columnSpanFull()->placeholder('—'),
                ]),
            ]),
            Section::make('Pipeline')->columnSpan(1)
                ->headerActions([EnquiryActions::status()])
                ->schema([
                    TextEntry::make('status')->badge()->size('lg'),
                    TextEntry::make('quote_amount')->label('Quote')->money('KES')->placeholder('Not quoted yet'),
                    TextEntry::make('assignee.name')->label('Assigned to')->placeholder('Unassigned'),
                    TextEntry::make('follow_up_at')->label('Next follow-up')->dateTime('D j M, H:i')->placeholder('None set')
                        ->color(fn (Enquiry $r) => $r->follow_up_at?->isPast() ? 'danger' : null),
                    TextEntry::make('lost_reason')->visible(fn (Enquiry $r) => $r->status === EnquiryStatus::Lost),
                    Actions::make([EnquiryActions::followUp(), EnquiryActions::addNote()]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (Enquiry $r) => static::getUrl('view', ['record' => $r]))
            ->columns([
                TextColumn::make('reference')->label('Ref')->searchable()->fontFamily('mono')->size('sm')->color('gray'),
                TextColumn::make('name')->searchable()->weight('bold')->description(fn (Enquiry $r) => $r->location),
                TextColumn::make('service.nav_title')->label('Service')->badge()->color('gray'),
                TextColumn::make('budget_label')->label('Budget')->toggleable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('quote_amount')->money('KES')->label('Quote')->toggleable()->placeholder('—'),
                TextColumn::make('follow_up_at')->label('Follow-up')->since()->sortable()->placeholder('—')
                    ->color(fn (Enquiry $r) => $r->follow_up_at?->isPast() ? 'danger' : 'warning'),
                TextColumn::make('assignee.name')->label('Owner')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('utm_source')->label('Campaign')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Received')->since()->sortable()->tooltip(fn (Enquiry $r) => $r->created_at->format('j M Y, H:i')),
            ])
            ->filters([
                SelectFilter::make('status')->options(EnquiryStatus::class)->multiple(),
                SelectFilter::make('service_id')->relationship('service', 'title')->label('Service'),
                SelectFilter::make('assigned_to')->label('Owner')->options(fn () => User::pluck('name', 'id')),
                Filter::make('follow_up_due')->label('Follow-up due')->query(fn (Builder $q) => $q->whereNotNull('follow_up_at')->where('follow_up_at', '<=', now()->endOfDay())),
                Filter::make('open')->label('Open leads only')->query(fn (Builder $q) => $q->whereNotIn('status', [EnquiryStatus::Won, EnquiryStatus::Lost, EnquiryStatus::Spam])),
            ])
            ->recordActions([
                EnquiryActions::whatsapp()->iconButton(),
                ActionGroup::make([
                    ViewAction::make(), EditAction::make(), EnquiryActions::status(), EnquiryActions::followUp(), EnquiryActions::call(), EnquiryActions::email(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markSpam')->label('Mark as spam')->icon(Heroicon::OutlinedNoSymbol)
                        ->action(fn (Collection $records) => $records->each->update(['status' => EnquiryStatus::Spam]))->deselectRecordsAfterCompletion(),
                    BulkAction::make('assign')->label('Assign to…')->icon(Heroicon::OutlinedUser)
                        ->schema([Select::make('assigned_to')->options(fn () => User::where('is_active', true)->pluck('name', 'id'))->required()])
                        ->action(fn (Collection $records, array $data) => $records->each->update($data))->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\NotesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEnquiries::route('/'),
            'create' => Pages\CreateEnquiry::route('/create'),
            'view' => Pages\ViewEnquiry::route('/{record}'),
            'edit' => Pages\EditEnquiry::route('/{record}/edit'),
        ];
    }
}
