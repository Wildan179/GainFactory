<x-guest-layout title="Register">
    <div class="mb-6 space-y-1">
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">Create account</h1>
        <p class="text-[13px] text-muted-foreground">Start tracking your workouts.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <x-ui.input label="Name" name="name" :value="old('name')" required autofocus autocomplete="name" />
        <x-ui.input label="Email" name="email" type="email" :value="old('email')" required autocomplete="username" />
        <x-ui.input label="Password" name="password" type="password" required autocomplete="new-password" />
        <x-ui.input label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" />

        <x-ui.button type="submit" class="w-full">Register</x-ui.button>
    </form>

    <p class="mt-6 text-center text-sm text-muted-foreground">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-foreground underline-offset-4 hover:underline">Log in</a>
    </p>
</x-guest-layout>
