@props(['name', 'label', 'type' => 'text', 'value' => '', 'hint' => null])
<div class="min-w-0">
    <label for="{{ $name }}" class="business-label">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
        {{ $attributes->merge(['class' => 'business-input']) }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @if ($hint)<p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">{{ $hint }}</p>@endif
    @error($name)<p id="{{ $name }}-error" class="mt-1 font-semibold text-red-700 dark:text-red-300">{{ $message }}</p>@enderror
</div>
