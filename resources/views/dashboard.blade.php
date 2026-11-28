<x-layouts.app title="Inicio">
    <div class="mx-auto max-w-6xl space-y-8 text-zinc-900 dark:text-zinc-100">
        <div>
            <h1 class="text-3xl font-bold">Inicio</h1>
            <p class="mt-2 text-lg text-zinc-600 dark:text-zinc-300">Un resumen sencillo de tu negocio.</p>
        </div>

        <section aria-labelledby="periodo-titulo">
            <h2 id="periodo-titulo" class="mb-3 text-xl font-semibold">Elegir período</h2>
            <nav class="flex flex-wrap gap-3" aria-label="Período del resumen">
                @foreach (['hoy' => 'Hoy', 'semana' => 'Esta semana', 'mes' => 'Este mes', 'todo' => 'Todo'] as $value => $label)
                    <a href="{{ route('dashboard', ['periodo' => $value]) }}" @if ($period === $value) aria-current="page" @endif
                        class="rounded-xl border px-5 py-3 text-lg font-semibold {{ $period === $value ? 'border-blue-700 bg-blue-700 text-white' : 'border-zinc-300 bg-white text-zinc-800 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <p class="mt-3 text-base text-zinc-600 dark:text-zinc-300">Las compras se cuentan por fecha de compra y los pedidos por fecha de entrega.</p>
        </section>

        <section aria-label="Resumen del negocio" class="grid gap-4 md:grid-cols-3">
            @foreach ([
                ['Total invertido', \App\Support\Money::format($invested), 'cart'],
                ['Total vendido', \App\Support\Money::format($sold), 'check'],
                ['Ganancia total', \App\Support\Money::format($sold - $invested), 'money'],
            ] as [$label, $value, $icon])
                <div class="business-metric">
                    <div class="flex items-start gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-200"><x-business-icon :name="$icon" /></span>
                        <p class="pt-1 text-base font-semibold leading-6 text-zinc-600 dark:text-zinc-300">{{ $label }}</p>
                    </div>
                    <p class="mt-4 break-words text-3xl font-bold tracking-tight">{{ $value }}</p>
                </div>
            @endforeach
        </section>
        <p class="text-base text-zinc-600 dark:text-zinc-300">La ganancia es lo vendido menos lo invertido en compras. No incluye otros gastos.</p>

        <section aria-labelledby="semanas-titulo" class="space-y-4">
            <div>
                <h2 id="semanas-titulo" class="text-2xl font-bold">Comparación por semana</h2>
                <p class="mt-1 text-base text-zinc-600 dark:text-zinc-300">Todas las semanas con movimientos, de lunes a domingo. Las ventas se cuentan por fecha de entrega.</p>
            </div>
            @forelse ($weeks as $date => $summary)
                @php($weekStart = \Carbon\CarbonImmutable::parse($date))
                <article class="business-card space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-bold">Del {{ $weekStart->format('d/m/Y') }} al {{ $weekStart->addDays(6)->format('d/m/Y') }}</h3>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @if ($mostSold > 0 && $summary['sold'] === $mostSold)<span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-900">Más dinero vendido</span>@endif
                                @if ($mostProducts > 0 && $summary['quantity'] === $mostProducts)<span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-semibold text-blue-900">Más productos pedidos</span>@endif
                            </div>
                        </div>
                    </div>
                    <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ([
                            'Invertido' => \App\Support\Money::format($summary['invested']),
                            'Total vendido' => \App\Support\Money::format($summary['sold']),
                            'Ganancia' => \App\Support\Money::format($summary['sold'] - $summary['invested']),
                            'Productos pedidos' => number_format($summary['quantity']),
                        ] as $label => $value)
                            <div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-900">
                                <dt class="text-base text-zinc-600 dark:text-zinc-300">{{ $label }}</dt>
                                <dd class="mt-1 break-words text-xl font-bold">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <div class="flex flex-wrap gap-3">
                        <a class="business-link" href="{{ route('compras.index', ['semana' => $date]) }}"><x-business-icon name="cart" /> Ver compras</a>
                        <a class="business-link" href="{{ route('ventas.index', ['semana' => $date]) }}"><x-business-icon name="list" /> Ver ventas</a>
                    </div>
                </article>
            @empty
                <p class="business-card">Todavía no hay compras ni ventas para comparar.</p>
            @endforelse
            {{ $weeks->links() }}
        </section>

    </div>
</x-layouts.app>
