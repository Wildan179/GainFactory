@props(['variant' => 'default', 'size' => 'md', 'type' => 'button'])
@php
    $base = 'inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background disabled:pointer-events-none disabled:opacity-50';
    $variants = [
        'default' => 'bg-primary text-primary-foreground hover:opacity-90 active:opacity-85',
        'secondary' => 'bg-secondary text-secondary-foreground hover:bg-accent active:opacity-90',
        'outline' => 'border border-input bg-background text-foreground hover:bg-accent hover:text-accent-foreground',
        'ghost' => 'text-foreground hover:bg-accent hover:text-accent-foreground',
        'destructive' => 'bg-destructive text-destructive-foreground hover:opacity-90 active:opacity-85',
    ];
    $sizes = [
        'sm' => 'h-9 px-3 text-xs',
        'md' => 'h-11 px-4',
        'lg' => 'h-12 px-6 text-base',
        'icon' => 'size-11',
    ];
    $variantClass = $variants[$variant] ?? $variants['default'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $classes = "$base $variantClass $sizeClass";
@endphp
@if ($attributes->has('href'))
    <a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
