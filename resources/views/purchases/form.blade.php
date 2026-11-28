<form action="{{ $purchase->exists ? route('compras.update', $purchase) : route('compras.store') }}" method="POST" class="business-card space-y-6" data-total-form>
    @csrf
    @if ($purchase->exists) @method('PUT') @endif
    <div class="grid grid-cols-1 gap-x-6 gap-y-6 md:grid-cols-2">
        <x-business-field name="product_name" label="Nombre del producto" :value="$purchase->product_name" placeholder="Ejemplo: harina" maxlength="150" required />
        <x-business-field name="purchase_date" label="Fecha de compra" type="date" :value="$purchase->purchase_date?->format('Y-m-d') ?? now()->toDateString()" required />
        <x-business-field name="quantity" label="Cantidad comprada" type="number" :value="$purchase->quantity" placeholder="Ejemplo: 10" min="1" max="1000000" step="1" inputmode="numeric" required data-quantity />
        <x-business-field name="unit_price" label="Precio por unidad (Q)" type="number" :value="$purchase->unit_price" placeholder="Ejemplo: 5.00" min="0" max="999999.99" step="0.01" inputmode="decimal" required data-price />
    </div>
    <div class="rounded-xl border border-solid border-blue-200 bg-blue-50 p-5 text-blue-950">
        <p class="text-lg">Total de la compra</p>
        <output class="text-3xl font-bold" data-total>Q{{ number_format((float) ($purchase->total ?? 0), 2) }}</output>
        <p class="mt-1 text-sm">El total se calcula automáticamente al guardar.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <button class="business-save w-full sm:w-auto" type="submit"><x-business-icon name="save" /> {{ $purchase->exists ? 'Guardar cambios' : 'Guardar compra' }}</button>
        @if ($purchase->exists)<a class="business-link" href="{{ route('compras.index') }}"><x-business-icon name="back" /> Volver a compras</a>@endif
    </div>
</form>
