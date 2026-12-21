<?php

namespace App\Filament\Resources\Newsletters;

use App\Enums\NewsletterStatus;
use App\Mail\NewsletterMail;
use App\Models\Newsletter;
use App\Models\Subscriber;
use App\Support\MailConfig;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;

class NewsletterActions
{
    public static function preview(): Action
    {
        return Action::make('preview')->icon(Heroicon::OutlinedEye)->color('gray')
            ->url(fn (Newsletter $record) => route('admin.newsletter.preview', $record))->openUrlInNewTab();
    }

    public static function test(): Action
    {
        return Action::make('sendTest')->label('Send test')->icon(Heroicon::OutlinedBeaker)->color('gray')
            ->modalDescription('Sends this newsletter to one address so you can check it in a real inbox. Tracking is off for tests.')
            ->schema([TextInput::make('email')->email()->required()->default(fn () => auth()->user()->email)])
            ->action(function (Newsletter $record, array $data) {
                try {
                    MailConfig::apply();
                    Mail::to($data['email'])->send(new NewsletterMail($record, null, true));
                    Notification::make()->title('Test sent to '.$data['email'])
                        ->body(config('mail.default') === 'log'
                            ? 'Email is in "log" mode, so the message was written to the log file and not delivered. Set up SMTP in Settings > Email.'
                            : 'Check the inbox (and the spam folder).')
                        ->success()->send();
                } catch (\Throwable $e) {
                    Notification::make()->title('Could not send')->body(str($e->getMessage())->limit(300))->danger()->persistent()->send();
                }
            });
    }

    public static function send(): Action
    {
        return Action::make('sendNow')->label('Send now')->icon(Heroicon::OutlinedPaperAirplane)->color('primary')
            ->visible(fn (Newsletter $record) => in_array($record->status, [NewsletterStatus::Draft, NewsletterStatus::Scheduled], true))
            ->requiresConfirmation()
            ->modalHeading('Send this newsletter?')
            ->modalDescription(fn () => 'It will go to '.number_format(Subscriber::subscribed()->count()).' subscribers, at '.setting('mail.per_minute', 20).' emails per minute. This cannot be undone.')
            ->modalSubmitActionLabel('Yes, send it')
            ->action(function (Newsletter $record) {
                if (Subscriber::subscribed()->doesntExist()) {
                    Notification::make()->title('No subscribers yet')->warning()->send();

                    return;
                }
                $count = $record->dispatchToSubscribers();
                Notification::make()->title('Sending started')->body($count.' emails queued. Progress shows on the campaign page.')->success()->send();
            });
    }

    public static function schedule(): Action
    {
        return Action::make('schedule')->icon(Heroicon::OutlinedClock)->color('gray')
            ->visible(fn (Newsletter $record) => $record->status === NewsletterStatus::Draft)
            ->schema([DateTimePicker::make('scheduled_at')->label('Send on')->native(false)->seconds(false)->minDate(now())->required()])
            ->action(function (Newsletter $record, array $data) {
                $record->update(['status' => NewsletterStatus::Scheduled, 'scheduled_at' => $data['scheduled_at']]);
                Notification::make()->title('Scheduled')->success()->send();
            });
    }

    public static function unschedule(): Action
    {
        return Action::make('unschedule')->label('Cancel schedule')->icon(Heroicon::OutlinedXCircle)->color('danger')
            ->visible(fn (Newsletter $record) => $record->status === NewsletterStatus::Scheduled)
            ->requiresConfirmation()
            ->action(fn (Newsletter $record) => $record->update(['status' => NewsletterStatus::Draft, 'scheduled_at' => null]));
    }

    public static function duplicate(): Action
    {
        return Action::make('duplicate')->icon(Heroicon::OutlinedDocumentDuplicate)->color('gray')
            ->action(function (Newsletter $record, $livewire) {
                $copy = $record->replicate(['status', 'scheduled_at', 'sent_at', 'recipients_count']);
                $copy->fill(['subject' => $record->subject.' (copy)', 'status' => NewsletterStatus::Draft, 'created_by' => auth()->id()])->save();
                $livewire->redirect(NewsletterResource::getUrl('edit', ['record' => $copy]));
            });
    }
}
