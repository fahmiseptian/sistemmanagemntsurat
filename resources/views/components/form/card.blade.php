@props([
    'title' => null,
    'description' => null,
    'maxWidth' => 'xl',
])

@php
    $widthClass = match($maxWidth) {
        'sm' => 'max-w-lg',
        'md' => 'max-w-2xl',
        'lg' => 'max-w-3xl',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        'full' => 'max-w-none',
        default => 'max-w-xl',
    };
@endphp

<div {{ $attributes->merge(['class' => $widthClass . ' form-card']) }}>
    @if($title)
        <div class="form-card-header">
            <h2 class="text-base font-semibold text-gray-900">{{ $title }}</h2>
            @if($description)
                <p class="text-sm text-gray-500 mt-0.5">{{ $description }}</p>
            @endif
        </div>
    @endif
    <div class="form-card-body">
        {{ $slot }}
    </div>
</div>
