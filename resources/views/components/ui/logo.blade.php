@props(['size' => 'size-8'])
<img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}"
     {{ $attributes->merge(['class' => "$size shrink-0 rounded-md bg-black object-cover"]) }}>