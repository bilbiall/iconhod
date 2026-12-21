<?php

namespace App\Filament\Resources\Enquiries;

use App\Enums\EnquiryStatus;
use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

/** Quick sales actions shared by the table and the enquiry page */
class EnquiryActions
{
    public static function whatsapp(): Action
    {
        return Action::make('whatsapp')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleLeftRight)->color('success')
            ->url(fn (Enquiry $r) => 'https://wa.me/'.$r->whatsapp_phone.'?text='.rawurlencode(
                'Hello '.$r->name.', thank you for contacting ICONHOD about '.($r->service?->title ?? 'your project').' (Ref: #'.$r->reference.'). '
            ))->openUrlInNewTab();
    }

    public static function call(): Action
    {
        return Action::make('call')->icon(Heroicon::OutlinedPhone)->color('gray')->url(fn (Enquiry $r) => 'tel:+'.$r->whatsapp_phone);
    }

    public static function email(): Action
    {
        return Action::make('email')->icon(Heroicon::OutlinedEnvelope)->color('gray')
            ->visible(fn (Enquiry $r) => filled($r->email))
            ->url(fn (Enquiry $r) => 'mailto:'.$r->email.'?subject='.rawurlencode('Your ICONHOD enquiry '.$r->reference));
    }

    public static function status(): Action
    {
        return Action::make('changeStatus')->label('Update status')->icon(Heroicon::OutlinedArrowPath)->color('primary')
            ->fillForm(fn (Enquiry $r) => ['status' => $r->status, 'quote_amount' => $r->quote_amount, 'lost_reason' => $r->lost_reason])
            ->schema([
                Select::make('status')->options(EnquiryStatus::class)->required()->live(),
                TextInput::make('quote_amount')->label('Quote amount (KES)')->numeric()->prefix('KES')
                    ->visible(fn ($get) => in_array($get('status'), [EnquiryStatus::Quoted, EnquiryStatus::Won, 'quoted', 'won'], true)),
                TextInput::make('lost_reason')->label('Why was it lost?')->placeholder('e.g. Budget, chose another contractor, no response')
                    ->visible(fn ($get) => in_array($get('status'), [EnquiryStatus::Lost, 'lost'], true)),
                Textarea::make('note')->label('Add a note (optional)')->rows(2),
            ])
            ->action(function (Enquiry $r, array $data) {
                $note = $data['note'] ?? null;
                unset($data['note']);
                $r->update(array_filter($data, fn ($v) => $v !== null));
                if ($note) {
                    $r->notes()->create(['user_id' => auth()->id(), 'type' => 'note', 'note' => $note]);
                }
                Notification::make()->title('Enquiry updated')->success()->send();
            });
    }

    public static function followUp(): Action
    {
        return Action::make('followUp')->label('Follow-up')->icon(Heroicon::OutlinedBellAlert)->color('warning')
            ->fillForm(fn (Enquiry $r) => ['follow_up_at' => $r->follow_up_at ?? now()->addDay()->setTime(10, 0)])
            ->schema([
                DateTimePicker::make('follow_up_at')->label('Remind me on')->native(false)->seconds(false)->required(),
                Textarea::make('note')->label('What to follow up on')->rows(2),
            ])
            ->action(function (Enquiry $r, array $data) {
                $r->update(['follow_up_at' => $data['follow_up_at']]);
                $r->notes()->create(['user_id' => auth()->id(), 'type' => 'system', 'note' => 'Follow-up set for '.\Carbon\Carbon::parse($data['follow_up_at'])->format('j M Y, H:i').($data['note'] ? ': '.$data['note'] : '')]);
                Notification::make()->title('Follow-up scheduled')->success()->send();
            });
    }

    public static function addNote(): Action
    {
        return Action::make('addNote')->label('Add note')->icon(Heroicon::OutlinedPencilSquare)->color('gray')
            ->schema([Textarea::make('note')->required()->rows(3)])
            ->action(fn (Enquiry $r, array $data) => $r->notes()->create(['user_id' => auth()->id(), 'type' => 'note', 'note' => $data['note']]));
    }
}
