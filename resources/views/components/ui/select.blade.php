@props(['label' => null, 'name', 'options' => [], 'value' => null, 'placeholder' => 'Select...', 'autosubmit' => false, 'error' => null])
@php
    $items = collect($options)->map(fn ($l, $k) => ['v' => (string) $k, 'l' => $l])->values();
    $error = $error ?? ($name ? $errors->first($name) : null);
    $border = $error ? 'border-destructive focus-visible:ring-destructive' : 'border-input focus-visible:ring-ring';
@endphp
<div class="space-y-1.5"
     x-data="{
        open: false,
        value: @js($value === null ? null : (string) $value),
        items: @js($items),
        active: 0,
        autosubmit: @js((bool) $autosubmit),
        get current() { return this.items.find(i => i.v === this.value) },
        choose(i) {
            if (!i) return;
            const changed = this.value !== i.v;
            this.value = i.v;
            this.open = false;
            this.$refs.btn.focus();
            if (this.autosubmit && changed) {
                this.$nextTick(() => this.$el.closest('form')?.submit());
            }
        },
        move(d) {
            if (!this.items.length) return;
            this.active = (this.active + d + this.items.length) % this.items.length;
        },
     }"
     @click.outside="open = false"
     @keydown.escape="open = false">
    @if ($label)
        <label class="block text-sm font-medium text-foreground">{{ $label }}</label>
    @endif
    <input type="hidden" name="{{ $name }}" :value="value ?? ''">
    <div class="relative">
        <button type="button" x-ref="btn" @click="open = !open"
            aria-haspopup="listbox" :aria-expanded="open"
            @keydown.arrow-down.prevent="open ? move(1) : (open = true)"
            @keydown.arrow-up.prevent="open ? move(-1) : (open = true)"
            @keydown.enter.prevent="open ? choose(items[active]) : (open = true)"
            class="flex h-11 w-full cursor-pointer items-center justify-between gap-2 rounded-md border {{ $border }} bg-background px-3 text-left text-sm transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:ring-offset-background">
            <span class="truncate" x-text="current ? current.l : @js($placeholder)" :class="!current && 'text-muted-foreground'"></span>
            <x-ui.icon name="chevron-down" class="size-4 shrink-0 text-muted-foreground transition-transform duration-150" ::class="open && 'rotate-180'" />
        </button>
        <ul x-show="open" x-cloak role="listbox"
            class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md border border-border bg-background p-1 text-foreground">
            <template x-for="(item, i) in items" :key="item.v">
                <li @click="choose(item)" @mouseenter="active = i" role="option" :aria-selected="value === item.v"
                    class="flex min-h-10 cursor-pointer items-center justify-between gap-2 rounded-sm px-2.5 py-1.5 text-sm transition-colors duration-150"
                    :class="active === i ? 'bg-accent text-accent-foreground' : ''">
                    <span class="truncate" x-text="item.l"></span>
                    <x-ui.icon name="check" class="size-4 shrink-0 text-primary" x-show="value === item.v" />
                </li>
            </template>
            <li x-show="items.length === 0" class="px-2.5 py-2 text-xs text-muted-foreground">No options available.</li>
        </ul>
    </div>
    @if ($error)
        <p class="text-xs text-destructive">{{ $error }}</p>
    @endif
</div>
