<x-guest-layout title="Forgot password">
    <div class="mb-6 space-y-1">
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">Forgot password</h1>
        <p class="text-[13px] text-muted-foreground">Enter your email and we'll send you a reset link.</p>
    </div>

    @if (session('status'))
        <p class="mb-4 rounded-md bg-[var(--success-bg)] px-3 py-2 text-sm text-[var(--success-fg)]">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-ui.input label="Email" name="email" type="email" :value="old('email')" required autofocus />
        <x-ui.button type="submit" class="w-full">Send reset link</x-ui.button>
    </form>

    <p class="mt-6 text-center text-sm text-muted-foreground">
        <a href="{{ route('login') }}" class="font-medium text-foreground underline-offset-4 hover:underline">Back to log in</a>
    </p>
</x-guest-layout>
