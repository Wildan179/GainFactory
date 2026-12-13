@props(['label', 'value', 'unit' => null, 'delta' => null])
<x-ui.card>
    <p class="text-[13px] text-muted-foreground">{{ $label }}</p>
    <p class="mt-2 text-3xl font-semibold tabular-nums">
        {{ $value }}@if ($unit)<span class="ml-1 text-sm font-normal text-muted-foreground">{{ $unit }}</span>@endif
    </p>
    @if ($delta)<p class="mt-1 text-xs text-muted-foreground">{{ $delta }}</p>@endif
</x-ui.card>