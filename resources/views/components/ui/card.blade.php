@props(['padding' => 'default'])
@php
    $bodyClass = $padding === 'none' ? '' : 'p-5 lg:p-6';
@endphp
<div {{ $attributes->merge(['class' => 'rounded-lg border border-border bg-card text-card-foreground']) }}>
    @isset($header)
        <div class="flex flex-col gap-1 p-5 pb-0 lg:p-6 lg:pb-0">{{ $header }}</div>
    @endisset
    <div class="{{ $bodyClass }}">{{ $slot }}</div>
    @isset($footer)
        <div class="flex items-center border-t border-border px-5 py-4 lg:px-6">{{ $footer }}</div>
    @endisset
</div>
