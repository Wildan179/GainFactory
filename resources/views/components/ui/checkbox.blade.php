@props(['size' => 'md', 'label' => null])
@php $s = $size === 'lg' ? 'size-8' : 'size-5'; @endphp
<label class="inline-flex cursor-pointer items-center gap-2">
    <input type="checkbox" {{ $attributes->merge(['class' => 'peer sr-only']) }}>
    <span class="{{ $s }} grid shrink-0 place-items-center rounded-[4px] border border-input transition-colors duration-150 peer-checked:border-primary peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-ring [&>svg]:opacity-0 peer-checked:[&>svg]:opacity-100">
        <x-ui.icon name="check" class="size-3/4 text-primary-foreground" />
    </span>
    @if ($label) <span class="text-sm">{{ $label }}</span> @endif
</label>