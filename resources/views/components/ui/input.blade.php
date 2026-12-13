@props(['label' => null, 'name' => null, 'error' => null])
@php
    $error = $error ?? ($name ? $errors->first($name) : null);
    $id = $attributes->get('id', $name);
@endphp
<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $id }}" class="text-sm font-medium">{{ $label }}</label>
    @endif
    <input id="{{ $id }}" name="{{ $name }}"
        {{ $attributes->merge(['type' => 'text', 'class' => 'h-10 w-full rounded-md border border-input bg-transparent px-3 text-sm placeholder:text-muted-foreground transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50']) }}>
    @if ($error)
        <p class="text-xs text-destructive">{{ $error }}</p>
    @endif
</div>