@props([
    'title',
    'description' => null,
    'back' => null,
    'backLabel' => 'Kembali',
])

<div class="form-page-header">
    @if($back)
        <a href="{{ $back }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-[#2d337a] mb-3 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            {{ $backLabel }}
        </a>
    @endif
    <h1 class="form-page-title">{{ $title }}</h1>
    @if($description)
        <p class="form-page-desc">{{ $description }}</p>
    @endif
</div>
