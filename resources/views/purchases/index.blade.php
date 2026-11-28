<x-layouts.app title="Compras">
    <div class="mx-auto max-w-5xl space-y-8 text-zinc-900 dark:text-zinc-100">
        <div><h1 class="text-3xl font-bold">Compras</h1><p class="mt-2 text-lg text-zinc-600 dark:text-zinc-300">Registra lo que compraste y consulta tus compras anteriores.</p></div>
        <x-business-feedback />
        <section aria-labelledby="nueva-compra"><h2 id="nueva-compra" class="mb-4 text-2xl font-bold">Nueva compra</h2>@include('purchases.form', ['purchase' => new \App\Models\Purchase])</section>
        <section aria-labelledby="buscar-compras" class="space-y-4">
            
            <form method="GET" action="{{ route('compras.index') }}" class="flex flex-wrap items-end gap-3">
                <input type="hidden" name="semana" value="{{ $week?->toDateString() ?? 'todas' }}">
                <div class="min-w-0 flex-1">
                    <label class="business-label" for="buscar">Buscar producto</label>
                    <input class="business-input" id="buscar" name="buscar" value="{{ $search }}" placeholder="Ejemplo: harina" maxlength="150">
                </div>
                <button class="business-link" type="submit"><x-business-icon name="search" /> Buscar</button>
                @if ($search !== '')<a class="business-link" href="{{ route('compras.index', ['semana' => $week?->toDateString() ?? 'todas']) }}">Limpiar búsqueda</a>@endif
            </form>
            @if ($purchases !== null)
            @forelse ($purchases as $purchase)
                <article class="business-card space-y-2">
                    <h3 class="break-words text-xl font-bold">{{ $purchase->product_name }}</h3>
                    <p><strong>Fecha:</strong> {{ $purchase->purchase_date->format('d/m/Y') }}</p>
                    <p><strong>Cantidad:</strong> {{ number_format($purchase->quantity) }} &nbsp; <strong>Precio por unidad:</strong> Q{{ number_format((float) $purchase->unit_price, 2) }}</p>
                    <p class="text-lg font-bold">Total: Q{{ number_format((float) $purchase->total, 2) }}</p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a class="business-link" href="{{ route('compras.edit', $purchase) }}"><x-business-icon name="edit" /> Editar</a>
                        <form method="POST" action="{{ route('compras.destroy', $purchase) }}" onsubmit="return confirm('¿Eliminar esta compra? Esta acción no se puede deshacer.')">
                            @csrf @method('DELETE')
                            <button class="business-delete" type="submit"><x-business-icon name="delete" /> Eliminar</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="business-card">No se encontraron compras con ese nombre en este período.</p>
            @endforelse
            {{ $purchases->links() }}
            @else
                <p class="text-zinc-600 dark:text-zinc-300">Escribe el nombre de un producto para consultar tus compras.</p>
            @endif
        </section>
    </div>
</x-layouts.app>
