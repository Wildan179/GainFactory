@props(['variant' => 'neutral'])
@php
    $variants = [
        'pending' => 'bg-[var(--warning-bg)] text-[var(--warning-fg)]',
        'done' => 'bg-[var(--success-bg)] text-[var(--success-fg)]',
        'pr' => 'bg-primary text-primary-foreground',
        'neutral' => 'bg-muted text-muted-foreground',
        'destructive' => 'bg-[var(--danger-bg)] text-[var(--danger-fg)]',
    ];
    $cls = $variants[$variant] ?? $variants['neutral'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium tracking-tight tabular-nums {$cls}"]) }}>{{ $slot }}</span>
