<?php

namespace App\Support;

use Illuminate\Support\Facades\Mail;

/**
 * Applies the SMTP details saved in Admin → Settings → Email at runtime,
 * so the client can change mail servers without touching .env.
 */
class MailConfig
{
    public static function apply(?array $s = null): void
    {
        try {
            $s ??= setting('mail');
        } catch (\Throwable) {
            return;
        }
        if (! is_array($s)) {
            return;
        }

        if (($s['mailer'] ?? 'log') === 'smtp' && filled($s['host'] ?? null)) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.scheme' => ($s['encryption'] ?? null) === 'ssl' ? 'smtps' : 'smtp',
                'mail.mailers.smtp.host' => $s['host'],
                'mail.mailers.smtp.port' => (int) ($s['port'] ?: 587),
                'mail.mailers.smtp.username' => $s['username'] ?? null,
                'mail.mailers.smtp.password' => $s['password'] ?? null,
                'mail.mailers.smtp.timeout' => 20,
            ]);
        } elseif (($s['mailer'] ?? null) === 'log') {
            config(['mail.default' => 'log']);
        }

        if (filled($s['from_address'] ?? null)) {
            config(['mail.from.address' => $s['from_address'], 'mail.from.name' => $s['from_name'] ?? 'ICONHOD']);
        }

        // Forget mailers that were already built with the old settings
        if (app()->resolved('mail.manager')) {
            Mail::purge('smtp');
            Mail::purge('log');
            Mail::forgetMailers();
        }
    }
}
