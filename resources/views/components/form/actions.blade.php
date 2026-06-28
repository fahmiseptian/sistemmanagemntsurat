@props([
    'cancelUrl' => null,
    'cancelLabel' => 'Batal',
    'submitLabel' => 'Simpan',
])

<div {{ $attributes->merge(['class' => 'form-actions']) }}>
    <button type="submit" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ $submitLabel }}
    </button>
    @if($cancelUrl)
        <a href="{{ $cancelUrl }}" class="btn-secondary">{{ $cancelLabel }}</a>
    @endif
    {{ $slot }}
</div>
