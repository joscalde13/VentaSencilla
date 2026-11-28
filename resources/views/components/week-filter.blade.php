@props(['week', 'action', 'search' => null])
<div class="business-card space-y-4">
    <div>
        <h3 class="text-xl font-bold">Consultar por semana</h3>
        <p class="mt-1 text-base text-zinc-600 dark:text-zinc-300">
            @if ($week)
                Semana del {{ $week->format('d/m/Y') }} al {{ $week->addDays(6)->format('d/m/Y') }}.
            @else
                Mostrando todas las semanas.
            @endif
        </p>
    </div>
    <form method="GET" action="{{ $action }}" class="flex flex-wrap items-end gap-3">
        @if ($search)<input type="hidden" name="buscar" value="{{ $search }}">@endif
        <div class="w-full sm:w-auto">
            <label for="semana" class="business-label">Elige cualquier día de la semana</label>
            <input id="semana" name="semana" type="date" class="business-input" value="{{ $week?->toDateString() ?? now()->toDateString() }}" required>
        </div>
        <button type="submit" class="business-link"><x-business-icon name="search" /> Ver semana</button>
    </form>
    <nav class="flex flex-wrap gap-3" aria-label="Cambiar de semana">
        @if ($week)
            <a class="business-link" href="{{ $action }}?{{ http_build_query(array_filter(['semana' => $week->subWeek()->toDateString(), 'buscar' => $search], fn ($value) => $value !== null && $value !== '')) }}"><x-business-icon name="back" /> Semana anterior</a>
            <a class="business-link" href="{{ $action }}?{{ http_build_query(array_filter(['semana' => $week->addWeek()->toDateString(), 'buscar' => $search], fn ($value) => $value !== null && $value !== '')) }}">Semana siguiente <x-business-icon name="next" /></a>
        @endif
        <a class="business-link" href="{{ $action }}?{{ http_build_query(array_filter(['semana' => now()->toDateString(), 'buscar' => $search], fn ($value) => $value !== null && $value !== '')) }}">Esta semana</a>
        <a class="business-link" href="{{ $action }}?{{ http_build_query(array_filter(['semana' => 'todas', 'buscar' => $search], fn ($value) => $value !== null && $value !== '')) }}">Todas las semanas</a>
    </nav>
</div>
