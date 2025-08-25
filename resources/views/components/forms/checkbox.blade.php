@props([
    'label',
    'name',
    'value' => 1,
    'checked' => false,
])

<label class="inline-flex items-center mb-4">
    <input
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        {{ $checked ? 'checked' : '' }}
        {{ $attributes->merge(['class' => 'form-checkbox h-5 w-5 text-blue-600']) }}
    >
    <span class="pl-1 font-bold text-xl">{{ $label }}</span>
</label>