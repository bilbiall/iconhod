<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class LeadSettings extends Settings
{
    /** @var array<string, string> key => label */
    public array $budget_ranges;
    /** @var array<string, string> */
    public array $timelines;
    /** @var array<int, string> */
    public array $notification_emails;
    public bool $exit_intent;
    public bool $newsletter_signup;

    public static function group(): string
    {
        return 'leads';
    }
}
