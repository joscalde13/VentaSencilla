<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main class="pb-28 lg:pb-6">
        {{ $slot }}
    </flux:main>
</x-layouts.app.sidebar>
