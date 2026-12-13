<div {{ $attributes->merge(['class' => 'rounded-lg border border-border bg-card text-card-foreground']) }}>
    @isset($header)
        <div class="flex flex-col gap-1 p-5 pb-0 lg:p-6 lg:pb-0">{{ $header }}</div>
    @endisset
    <div class="p-5 lg:p-6">{{ $slot }}</div>
    @isset($footer)
        <div class="flex items-center border-t border-border p-5 lg:px-6">{{ $footer }}</div>
    @endisset
</div>