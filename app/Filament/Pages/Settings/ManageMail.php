<?php

namespace App\Filament\Pages\Settings;

use App\Mail\BrandedMail;
use App\Models\MailLog;
use App\Settings\MailSettings;
use App\Support\MailConfig;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;

class ManageMail extends BaseSettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAtSymbol;

    protected static ?string $navigationLabel = 'Email (SMTP)';

    protected static ?string $title = 'Email (SMTP)';

    protected static ?int $navigationSort = 6;

    protected static ?string $slug = 'settings/email';

    protected static string $settings = MailSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('How the site sends email')->schema([
                ToggleButtons::make('mailer')->hiddenLabel()->inline()->required()->live()
                    ->options(['smtp' => 'SMTP server', 'log' => 'Test mode (log only)'])
                    ->icons(['smtp' => Heroicon::OutlinedServer, 'log' => Heroicon::OutlinedDocumentText])
                    ->helperText(fn (Get $get) => $get('mailer') === 'log'
                        ? 'Emails are written to storage/logs/laravel.log instead of being sent. Use this while building the site.'
                        : 'Use the details from cPanel > Email Accounts > Connect Devices, or from Google Workspace / Zoho.'),
            ]),
            Section::make('SMTP server')->columns(2)->visible(fn (Get $get) => $get('mailer') === 'smtp')->schema([
                TextInput::make('host')->required()->placeholder('mail.iconhod.co.ke'),
                Select::make('preset')->label('Quick fill')->dehydrated(false)->placeholder('Choose a provider…')->live()
                    ->options(['cpanel' => 'cPanel hosting (SSL 465)', 'cpanel_tls' => 'cPanel hosting (TLS 587)', 'google' => 'Google Workspace', 'zoho' => 'Zoho Mail'])
                    ->afterStateUpdated(function (?string $state, Set $set) {
                        [$host, $port, $enc] = match ($state) {
                            'google' => ['smtp.gmail.com', 587, 'tls'],
                            'zoho' => ['smtp.zoho.com', 465, 'ssl'],
                            'cpanel_tls' => ['mail.'.parse_url(config('app.url'), PHP_URL_HOST), 587, 'tls'],
                            'cpanel' => ['mail.'.parse_url(config('app.url'), PHP_URL_HOST), 465, 'ssl'],
                            default => [null, null, null],
                        };
                        if ($host) {
                            $set('host', $host);
                            $set('port', $port);
                            $set('encryption', $enc);
                        }
                    }),
                TextInput::make('port')->numeric()->required()->default(465),
                Select::make('encryption')->options(['ssl' => 'SSL (usually port 465)', 'tls' => 'TLS / STARTTLS (usually port 587)'])->placeholder('None'),
                TextInput::make('username')->placeholder('info@iconhod.co.ke')->autocomplete('off'),
                TextInput::make('password')->password()->revealable()->autocomplete('new-password')
                    ->placeholder(fn () => filled(app(MailSettings::class)->password) ? '•••••••• (saved, leave empty to keep)' : '')
                    ->helperText('Stored encrypted.'),
            ]),
            Section::make('Sender')->columns(2)->schema([
                TextInput::make('from_address')->label('From email')->email()->required()
                    ->helperText('Use an address on your own domain, and the same mailbox as the SMTP username where possible, so emails are not marked as spam.'),
                TextInput::make('from_name')->label('From name')->required(),
                TextInput::make('per_minute')->label('Newsletter speed')->numeric()->minValue(1)->maxValue(500)->suffix('emails / minute')->required()
                    ->helperText('Shared hosting often allows 100 to 500 emails per hour. 20 per minute is safe for most cPanel plans.'),
            ]),
            Section::make('Deliverability tips')->collapsed()->schema([
                Text::make('Make sure the domain has SPF, DKIM and DMARC records (cPanel > Email Deliverability shows and fixes them). Without these, Gmail and Outlook may send your newsletters to spam.'),
            ]),
        ]);
    }

    /** Keep the saved password when the field is left empty */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['password'] = null;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (blank($data['password'] ?? null)) {
            $data['password'] = app(MailSettings::class)->password;
        }
        $data['host'] ??= null;
        $data['port'] ??= null;
        $data['encryption'] ??= null;
        $data['username'] ??= null;

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendTest')->label('Send test email')->icon(Heroicon::OutlinedPaperAirplane)
                ->modalDescription('Uses the details on this page, even before you save them.')
                ->schema([TextInput::make('to')->label('Send to')->email()->required()->default(fn () => auth()->user()->email)])
                ->action(fn (array $data) => $this->sendTest($data['to'])),
        ];
    }

    public function sendTest(string $to): void
    {
        $settings = $this->form->getRawState();
        if (blank($settings['password'] ?? null)) {
            $settings['password'] = app(MailSettings::class)->password;
        }

        $started = microtime(true);
        try {
            MailConfig::apply($settings);
            Mail::to($to)->send(new BrandedMail(
                'ICONHOD test email',
                'Your email is working.',
                '<p>This test was sent from the ICONHOD website at '.now()->format('j M Y, H:i').'.</p>'
                .'<p>Mailer: <strong>'.e($settings['mailer']).'</strong>'.($settings['mailer'] === 'smtp' ? ' · '.e($settings['host']).':'.e($settings['port']).' ('.e($settings['encryption'] ?: 'no encryption').')' : '').'</p>'
                .'<p>If this landed in spam, check the SPF and DKIM records for your domain.</p>',
                'test'
            ));
            $secs = round(microtime(true) - $started, 1);

            Notification::make()->success()->persistent()
                ->title($settings['mailer'] === 'log' ? 'Test written to the log' : 'Test email sent')
                ->body($settings['mailer'] === 'log'
                    ? 'Test mode is on, so nothing was delivered. Switch to SMTP to send real email.'
                    : "The server accepted the email in {$secs}s. Check {$to} (and the spam folder). Remember to save these settings.")
                ->send();
        } catch (\Throwable $e) {
            MailLog::create(['to' => $to, 'subject' => 'ICONHOD test email', 'type' => 'test', 'status' => 'failed', 'error' => substr($e->getMessage(), 0, 2000)]);

            Notification::make()->danger()->persistent()
                ->title('The email could not be sent')
                ->body(str($e->getMessage())->limit(400).'<br><br><strong>Hint:</strong> '.$this->hint($e->getMessage()))
                ->send();
        } finally {
            MailConfig::apply(); // back to the saved settings
        }
    }

    private function hint(string $error): string
    {
        $e = strtolower($error);

        return match (true) {
            str_contains($e, 'authentication') || str_contains($e, '535') || str_contains($e, 'credentials') => 'The username or password was rejected. Use the full email address as the username. For Google, use an App Password.',
            str_contains($e, 'connection could not be established') || str_contains($e, 'timed out') || str_contains($e, 'refused') => 'The server could not be reached. Check the host and port. Try 465 with SSL or 587 with TLS.',
            str_contains($e, 'ssl') || str_contains($e, 'tls') || str_contains($e, 'certificate') => 'Encryption mismatch. Port 465 needs SSL, port 587 needs TLS.',
            str_contains($e, 'sender') || str_contains($e, '553') || str_contains($e, '550') => 'The server refused the "From" address. Use the same address as the SMTP username.',
            default => 'Double-check the host, port, encryption and login.',
        };
    }
}
