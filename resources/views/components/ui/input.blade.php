@props(['label' => null, 'name' => null, 'error' => null, 'hint' => null])
@php
    $error = $error ?? ($name ? $errors->first($name) : null);
    $id = $attributes->get('id', $name);
    $border = $error ? 'border-destructive focus-visible:ring-destructive' : 'border-input focus-visible:ring-ring';
@endphp
<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-foreground">{{ $label }}</label>
    @endif
    <input id="{{ $id }}" name="{{ $name }}"
        {{ $attributes->merge(['type' => 'text', 'class' => "h-11 w-full rounded-md border $border bg-background px-3 text-sm text-foreground placeholder:text-muted-foreground transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:ring-offset-background disabled:cursor-not-allowed disabled:opacity-50"]) }}>
    @if ($hint && ! $error)
        <p class="text-xs text-muted-foreground">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="text-xs text-destructive">{{ $error }}</p>
    @endif
</div>
