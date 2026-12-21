<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Role-based access for resources and pages.
 * Super Admin: everything. Set static $roles on the class, e.g. ['editor'].
 */
trait RestrictedByRole
{
    public static function allowed(): bool
    {
        $user = auth()->user();

        return $user && $user->hasAnyAccess(static::$roles ?? []);
    }

    public static function canViewAny(): bool
    {
        return static::allowed();
    }

    public static function canCreate(): bool
    {
        return static::allowed();
    }

    public static function canEdit(Model $record): bool
    {
        return static::allowed();
    }

    public static function canView(Model $record): bool
    {
        return static::allowed();
    }

    public static function canDelete(Model $record): bool
    {
        return static::allowed();
    }

    public static function canDeleteAny(): bool
    {
        return static::allowed();
    }

    public static function canAccess(array $parameters = []): bool
    {
        return static::allowed();
    }
}
