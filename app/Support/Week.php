<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class Week
{
    public static function fromRequest(Request $request): ?CarbonImmutable
    {
        if ($request->query('semana') === 'todas') {
            return null;
        }

        $validated = $request->validate(['semana' => ['nullable', 'date_format:Y-m-d']], [
            'semana.date_format' => 'Selecciona una fecha válida para la semana.',
        ]);

        return CarbonImmutable::parse($validated['semana'] ?? now()->toDateString())->startOfWeek(CarbonInterface::MONDAY);
    }

    public static function filter(Builder $query, string $column, ?CarbonImmutable $week): Builder
    {
        if ($week) {
            $query->whereDate($column, '>=', $week->toDateString())
                ->whereDate($column, '<=', $week->addDays(6)->toDateString());
        }

        return $query;
    }
}
