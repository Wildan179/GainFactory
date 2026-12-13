@props(['name', 'title' => null, 'description' => null, 'open' => false])
<div x-data="{ open: @js((bool) $open) }"
     x-on:open-dialog.window="if ($event.detail === '{{ $name }}') open = true"
     x-on:close-dialog.window="if ($event.detail === '{{ $name }}') open = false"
     x-on:keydown.escape.window="open = false"
     x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4">
    <div class="fixed inset-0 bg-foreground/20 backdrop-blur-[2px]" @click="open = false"></div>
    <div x-show="open" x-trap.noscroll="open" role="dialog" aria-modal="true"
         class="relative z-10 w-full max-w-md rounded-lg border border-border bg-background p-6 text-foreground">
        <button type="button" @click="open = false" aria-label="Close"
            class="absolute right-3 top-3 grid size-9 place-items-center rounded-md text-muted-foreground transition-colors duration-150 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            <x-ui.icon name="x" class="size-4" />
        </button>
        @if ($title)<h2 class="pr-8 text-base font-semibold tracking-tight">{{ $title }}</h2>@endif
        @if ($description)<p class="mt-1 text-[13px] text-muted-foreground">{{ $description }}</p>@endif
        <div class="mt-4">{{ $slot }}</div>
    </div>
</div>