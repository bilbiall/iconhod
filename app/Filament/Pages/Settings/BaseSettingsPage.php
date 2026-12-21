<?php

namespace App\Filament\Pages\Settings;

use Filament\Pages\SettingsPage;
use Illuminate\Support\Facades\Cache;
use UnitEnum;

/** Shared bits for all settings pages: grouping, super-admin access, cache refresh */
abstract class BaseSettingsPage extends SettingsPage
{
    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isSuperAdmin();
    }

    protected function afterSave(): void
    {
        Cache::forget('nav-services');
    }
}
