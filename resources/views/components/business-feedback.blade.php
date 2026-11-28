@if (session('success'))
    <div role="status" class="rounded-xl border border-green-300 bg-green-50 p-4 text-lg text-green-900">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div role="alert" class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-lg text-amber-950">
        <p class="font-bold">Revisa la información:</p>
        <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
