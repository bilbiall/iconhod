<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class ContactSettings extends Settings
{
    public string $whatsapp_number;
    public string $phone;
    public string $email;
    public string $address;
    public string $map_query;
    // Rows of [days, hours]
    public array $working_hours;

    public static function group(): string
    {
        return 'contact';
    }
}
