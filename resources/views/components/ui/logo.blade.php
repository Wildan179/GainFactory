@props(['variant' => 'full', 'size' => 'md'])

@php
    $tiles = [
        'sm' => 'size-7 rounded-md p-0.5',
        'md' => 'size-8 rounded-md p-0.5',
        'lg' => 'size-10 rounded-lg p-1',
    ];
    $wordmarks = [
        'sm' => 'text-sm',
        'md' => 'text-base',
        'lg' => 'text-lg',
    ];
    $tileClass = $tiles[$size] ?? $tiles['md'];
    $wordmarkClass = $wordmarks[$size] ?? $wordmarks['md'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <span class="{{ $tileClass }} grid shrink-0 place-items-center border border-border bg-background">
        <img
            src="{{ asset('images/logo.png') }}"
            alt="Gain Factory"
            class="size-full object-contain dark:invert"
        >
    </span>
    @if ($variant !== 'icon')
        <span class="{{ $wordmarkClass }} font-semibold tracking-[-0.02em] text-foreground">Gain Factory</span>
    @endif
</span>
