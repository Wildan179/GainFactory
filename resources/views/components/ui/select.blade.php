@props(['label' => null, 'name', 'options' => [], 'value' => null, 'placeholder' => 'Select...'])
@php
    $items = collect($options)->map(fn ($l, $k) => ['v' => (string) $k, 'l' => $l])->values();
@endphp
<div class="space-y-1.5"
     x-data="{
        open: false,
        value: @js($value === null ? null : (string) $value),
        items: @js($items),
        active: 0,
        get current() { return this.items.find(i => i.v === this.value) },
        choose(i) { this.value = i.v; this.open = false; this.$refs.btn.focus(); },
        move(d) { this.active = (this.active + d + this.items.length) % this.items.length },
     }"
     @click.outside="open = false"
     @keydown.escape="open = false">
    @if ($label)
        <label class="text-sm font-medium">{{ $label }}</label>
    @endif
    <input type="hidden" name="{{ $name }}" :value="value ?? ''">
    <div class="relative">
        <button type="button" x-ref="btn" @click="open = !open"
            @keydown.arrow-down.prevent="open ? move(1) : (open = true)"
            @keydown.arrow-up.prevent="move(-1)"
            @keydown.enter.prevent="open ? choose(items[active]) : (open = true)"
            class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-transparent px-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            <span x-text="current ? current.l : @js($placeholder)" :class="!current && 'text-muted-foreground'"></span>
            <x-ui.icon name="chevron-down" class="size-4 text-muted-foreground" />
        </button>
        <ul x-show="open" x-cloak
            class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md border border-border bg-background p-1">
            <template x-for="(item, i) in items" :key="item.v">
                <li @click="choose(item)" @mouseenter="active = i"
                    class="flex h-9 cursor-pointer items-center justify-between rounded-sm px-2 text-sm"
                    :class="active === i ? 'bg-accent text-accent-foreground' : ''">
                    <span x-text="item.l"></span>
                    <x-ui.icon name="check" class="size-4" x-show="value === item.v" />
                </li>
            </template>
        </ul>
    </div>
</div>