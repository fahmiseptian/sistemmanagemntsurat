@props([
    'label',
    'for' => null,
    'hint' => null,
    'required' => false,
    'optional' => false,
    'name' => null,
])

<div {{ $attributes->merge(['class' => '']) }}>
    <label @if($for) for="{{ $for }}" @endif class="form-label">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @elseif($optional)
            <span class="form-label-optional">(opsional)</span>
        @endif
    </label>
    {{ $slot }}
    @if($hint)
        <p class="form-hint">{{ $hint }}</p>
    @endif
    @if($name)
        @error($name)
            <p class="form-error">{{ $message }}</p>
        @enderror
    @endif
</div>
