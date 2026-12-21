<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class MailSettings extends Settings
{
    public string $mailer; // smtp or log
    public ?string $host;
    public ?int $port;
    public ?string $encryption; // tls, ssl or null
    public ?string $username;
    public ?string $password;
    public string $from_address;
    public string $from_name;
    public int $per_minute; // newsletter sending throttle for shared hosting limits

    public static function group(): string
    {
        return 'mail';
    }

    public static function encrypted(): array
    {
        return ['password'];
    }
}
