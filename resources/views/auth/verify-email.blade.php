<x-guest-layout title="Verify email">
    <div class="mb-6 space-y-1">
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">Verify your email</h1>
        <p class="text-[13px] text-muted-foreground">
            Thanks for signing up! Click the verification link we emailed you to get started.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <p class="mb-4 rounded-md bg-[var(--success-bg)] px-3 py-2 text-sm text-[var(--success-fg)]">
            A new verification link has been sent to your email address.
        </p>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-ui.button type="submit" class="w-full sm:w-auto">Resend verification email</x-ui.button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-ui.button type="submit" variant="ghost" class="w-full sm:w-auto">Log out</x-ui.button>
        </form>
    </div>
</x-guest-layout>
