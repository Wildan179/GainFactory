@props(['name', 'title' => null, 'description' => null])
<div x-data="{ open: false }"
     x-on:open-dialog.window="if ($event.detail === '{{ $name }}') open = true"
     x-on:close-dialog.window="if ($event.detail === '{{ $name }}') open = false"
     x-on:keydown.escape.window="open = false"
     x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4">
    <div class="absolute inset-0 bg-black/50" @click="open = false"></div>
    <div x-show="open" x-trap.noscroll="open" role="dialog" aria-modal="true"
         class="relative w-full max-w-md rounded-lg border border-border bg-background p-6">
        <button type="button" @click="open = false" aria-label="Close"
            class="absolute right-3 top-3 grid size-8 place-items-center rounded-md text-muted-foreground hover:bg-accent">
            <x-ui.icon name="x" class="size-4" />
        </button>
        @if ($title)<h2 class="text-base font-semibold">{{ $title }}</h2>@endif
        @if ($description)<p class="mt-1 text-[13px] text-muted-foreground">{{ $description }}</p>@endif
        <div class="mt-4">{{ $slot }}</div>
    </div>
</div>