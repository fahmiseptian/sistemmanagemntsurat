@props(['type' => 'info'])

@php
    $class = match($type) {
        'warning' => 'form-alert-warning',
        'success' => 'form-alert bg-green-50 border border-green-100 text-green-800',
        'error' => 'form-alert bg-red-50 border border-red-100 text-red-800',
        default => 'form-alert-info',
    };
    $iconColor = match($type) {
        'warning' => 'text-amber-500',
        'success' => 'text-green-500',
        'error' => 'text-red-500',
        default => 'text-blue-500',
    };
@endphp

<div {{ $attributes->merge(['class' => $class . ' mb-6']) }}>
    <svg class="w-5 h-5 shrink-0 {{ $iconColor }} mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <div class="flex-1">{{ $slot }}</div>
</div>
