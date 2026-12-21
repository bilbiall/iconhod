<?php

namespace App\Filament\Widgets;

/** Shared helpers for dashboard widgets */
trait WidgetAccess
{
    /** @var array<string> roles allowed besides super admin */
    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasAnyAccess(static::$roles ?? []);
    }

    /** Daily counts for the last $days days, zero-filled */
    protected static function daily(string $model, int $days, ?\Closure $scope = null, string $column = 'created_at', string $select = 'count(*)'): array
    {
        $from = now()->subDays($days - 1)->startOfDay();
        $q = $model::query()->where($column, '>=', $from);
        if ($scope) {
            $scope($q);
        }
        $rows = $q->selectRaw("date($column) as d, $select as c")->groupBy('d')->pluck('c', 'd');

        return collect(range(0, $days - 1))->mapWithKeys(function ($i) use ($from, $rows) {
            $d = $from->copy()->addDays($i)->toDateString();

            return [$d => (int) ($rows[$d] ?? 0)];
        })->all();
    }
}
