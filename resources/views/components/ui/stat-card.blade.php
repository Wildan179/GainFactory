@props(['label', 'value', 'unit' => null, 'delta' => null, 'icon' => null])
<x-ui.card>
    <div class="flex items-center justify-between gap-2">
        <p class="text-[13px] font-medium text-muted-foreground">{{ $label }}</p>
        @if ($icon)
            <span class="grid size-7 place-items-center rounded-md bg-muted text-muted-foreground">
                <x-ui.icon :name="$icon" class="size-3.5" />
            </span>
        @endif
    </div>
    <p class="mt-2.5 text-2xl font-semibold tracking-tight tabular-nums sm:text-3xl">
        {{ $value }}@if ($unit)<span class="ml-1 text-sm font-normal text-muted-foreground">{{ $unit }}</span>@endif
    </p>
    @if ($delta)
        <p class="mt-1.5 text-xs tabular-nums text-muted-foreground">{{ $delta }}</p>
    @endif
</x-ui.card>
