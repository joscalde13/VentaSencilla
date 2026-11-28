<x-layouts.app title="Ventas">
    <div class="mx-auto max-w-5xl space-y-8 text-zinc-900 dark:text-zinc-100">
        <div><h1 class="text-3xl font-bold">Ventas</h1><p class="mt-2 text-lg text-zinc-600 dark:text-zinc-300">Registra las ventas de tus productos.</p></div>
        <x-business-feedback />
        <section aria-labelledby="nueva-venta">
            <h2 id="nueva-venta" class="mb-4 text-2xl font-bold">Nueva venta</h2>
            <form method="POST" action="{{ route('ventas.store') }}" class="business-card space-y-6" data-total-form>
                @csrf
                <div class="grid grid-cols-1 gap-x-6 gap-y-6 md:grid-cols-2">
                    <x-business-field name="customer_name" label="Nombre del cliente" placeholder="Ejemplo: María López" maxlength="150" required />
                    <x-business-field name="delivery_date" label="Fecha de entrega" type="date" :value="now()->toDateString()" required />
                    <x-business-field name="quantity" label="Cantidad de productos" type="number" placeholder="Ejemplo: 10" min="1" max="1000000" step="1" inputmode="numeric" required data-quantity />
                    <div>
                        <label for="unit_price" class="business-label">Precio por unidad (Q)</label>
                        <input id="unit_price" type="number" value="10.00" class="business-input" readonly data-price>
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Precio fijo: Q10.00 por producto.</p>
                    </div>
                    <div class="md:col-span-2">
                        <fieldset>
                            <legend class="business-label">Hora de entrega</legend>
                            <div class="grid grid-cols-2 gap-4 sm:max-w-xl sm:grid-cols-3">
                                <div><label for="hour" class="block pb-1">Hora</label><select class="business-input" name="hour" id="hour" required><option value="">Hora</option>@for ($hour = 1; $hour <= 12; $hour++)<option value="{{ $hour }}" @selected(old('hour') == $hour)>{{ $hour }}</option>@endfor</select></div>
                                <div><label for="minute" class="block pb-1">Minutos</label><select class="business-input" name="minute" id="minute" required><option value="">Minutos</option>@for ($minute = 0; $minute < 60; $minute++)<option value="{{ $minute }}" @selected(old('minute') !== null && (string) old('minute') === (string) $minute)>{{ sprintf('%02d', $minute) }}</option>@endfor</select></div>
                                <div class="col-span-2 sm:col-span-1"><label for="period" class="block pb-1">AM o PM</label><select class="business-input" name="period" id="period" required><option value="">Elegir</option><option value="AM" @selected(old('period') === 'AM')>AM (mañana)</option><option value="PM" @selected(old('period') === 'PM')>PM (tarde/noche)</option></select></div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="md:col-span-2"><x-business-field name="delivery_place" label="Lugar de entrega" placeholder="Ejemplo: casa azul junto a la escuela" maxlength="255" required /></div>
                </div>
                <div class="rounded-xl border border-solid border-blue-200 bg-blue-50 p-5 text-blue-950">
                    <p class="text-lg">Total de la venta</p><output class="text-3xl font-bold" data-total>Q0.00</output>
                    <p class="mt-1 text-sm">El total se calcula automáticamente al guardar.</p>
                </div>
                <button class="business-save w-full sm:w-auto" type="submit"><x-business-icon name="save" /> Guardar venta</button>
            </form>
        </section>
        <section aria-labelledby="historial-ventas" class="space-y-4">
           
            @forelse ($sales as $sale)
                <article class="business-card space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="break-words text-xl font-bold">{{ $sale->customer_name }}</h3>
                    </div>
                    <p><strong>Productos:</strong> {{ number_format($sale->quantity) }} &nbsp; <strong>Precio por unidad:</strong> Q{{ number_format((float) $sale->unit_price, 2) }}</p>
                    <p><strong>Entrega:</strong> {{ $sale->delivery_date->format('d/m/Y') }}, {{ $sale->friendly_time }}</p>
                    <p class="break-words"><strong>Lugar:</strong> {{ $sale->delivery_place }}</p>
                    <p class="text-lg font-bold">Total: Q{{ number_format((float) $sale->total, 2) }}</p>
                </article>
            @empty
                <p class="business-card">No hay ventas en este período.</p>
            @endforelse
            {{ $sales->links() }}
        </section>
    </div>
</x-layouts.app>
