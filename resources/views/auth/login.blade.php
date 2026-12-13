<x-guest-layout>
    <div class="mb-6 space-y-1">
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">Welcome back</h1>
        <p class="text-[13px] text-muted-foreground">Log in to continue your training.</p>
    </div>

    @if (session('status'))
        <p class="mb-4 rounded-md bg-[var(--success-bg)] px-3 py-2 text-sm text-[var(--success-fg)]">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <x-ui.input label="Email" name="email" type="email" :value="old('email')" required autofocus autocomplete="username" />
        <x-ui.input label="Password" name="password" type="password" required autocomplete="current-password" />

        <div class="flex items-center justify-between">
            <x-ui.checkbox name="remember" label="Remember me" />
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-muted-foreground hover:text-foreground">Forgot password?</a>
            @endif
        </div>

        <x-ui.button type="submit" class="w-full">Log in</x-ui.button>
    </form>

    <p class="mt-6 text-center text-sm text-muted-foreground">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-foreground hover:underline">Register</a>
    </p>
</x-guest-layout>