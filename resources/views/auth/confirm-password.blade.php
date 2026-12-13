<x-guest-layout title="Confirm password">
    <div class="mb-6 space-y-1">
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">Confirm password</h1>
        <p class="text-[13px] text-muted-foreground">This is a secure area. Please confirm your password before continuing.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <x-ui.input label="Password" name="password" type="password" required autocomplete="current-password" />
        <x-ui.button type="submit" class="w-full">Confirm</x-ui.button>
    </form>
</x-guest-layout>
