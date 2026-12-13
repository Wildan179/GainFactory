@props(['tabs', 'default' => null])
<div x-data="{ tab: @js($default ?? array_key_first($tabs)) }">
    <div class="mb-4 inline-flex max-w-full flex-wrap rounded-lg bg-muted p-1" role="tablist">
        @foreach ($tabs as $key => $label)
            <button type="button" role="tab" @click="tab = '{{ $key }}'"
                :aria-selected="tab === '{{ $key }}'"
                :class="tab === '{{ $key }}' ? 'bg-background text-foreground border-border' : 'border-transparent text-muted-foreground hover:text-foreground'"
                class="min-h-9 cursor-pointer rounded-md border px-3.5 text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                {{ $label }}
            </button>
        @endforeach
    </div>
    @foreach ($tabs as $key => $label)
        <div x-show="tab === '{{ $key }}'" x-cloak role="tabpanel">{{ ${$key} ?? '' }}</div>
    @endforeach
</div>
