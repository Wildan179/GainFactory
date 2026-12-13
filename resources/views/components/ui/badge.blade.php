@props(['variant' => 'neutral'])
@php
    $variants = [
        'pending' => 'bg-[var(--warning-bg)] text-[var(--warning-fg)]',
        'done' => 'bg-[var(--success-bg)] text-[var(--success-fg)]',
        'pr' => 'bg-primary/10 text-primary',
        'neutral' => 'bg-muted text-muted-foreground',
    ];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {$variants[$variant]}"]) }}>{{ $slot }}</span>