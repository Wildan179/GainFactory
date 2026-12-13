<x-guest-layout title="Reset password">
    <div class="mb-6 space-y-1">
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">Reset password</h1>
        <p class="text-[13px] text-muted-foreground">Choose a new password.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-ui.input label="Email" name="email" type="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
        <x-ui.input label="New password" name="password" type="password" required autocomplete="new-password" />
        <x-ui.input label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" />

        <x-ui.button type="submit" class="w-full">Reset password</x-ui.button>
    </form>
</x-guest-layout>
