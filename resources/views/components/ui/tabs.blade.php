@props(['tabs', 'default' => null])
<div x-data="{ tab: @js($default ?? array_key_first($tabs)) }">
    <div class="mb-4 inline-flex rounded-md bg-muted p-1" role="tablist">
        @foreach ($tabs as $key => $label)
            <button type="button" role="tab" @click="tab = '{{ $key }}'"
                :class="tab === '{{ $key }}' ? 'bg-background text-foreground' : 'text-muted-foreground'"
                class="h-8 rounded-sm px-3 text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                {{ $label }}
            </button>
        @endforeach
    </div>
    @foreach ($tabs as $key => $label)
        <div x-show="tab === '{{ $key }}'" x-cloak role="tabpanel">{{ ${$key} ?? '' }}</div>
    @endforeach
</div>