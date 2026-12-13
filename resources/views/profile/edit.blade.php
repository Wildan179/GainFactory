<x-app-layout>
    <x-slot:title>Settings</x-slot:title>

    <div class="max-w-3xl space-y-6">
        {{-- Account --}}
        <x-ui.card>
            <x-slot:header>
                <h2 class="text-base font-semibold tracking-tight">Account</h2>
                <p class="text-[13px] text-muted-foreground">Manage your profile details and password.</p>
            </x-slot:header>

            <div class="space-y-6">
                @include('profile.partials.update-profile-information-form')

                <div class="border-t border-border pt-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </x-ui.card>

        {{-- Appearance --}}
        <x-ui.card>
            <x-slot:header>
                <h2 class="text-base font-semibold tracking-tight">Appearance</h2>
                <p class="text-[13px] text-muted-foreground">Choose your accent theme and color mode.</p>
            </x-slot:header>

            @include('profile.partials.appearance-form')
        </x-ui.card>

        {{-- Danger zone --}}
        <x-ui.card class="border-destructive/30">
            <x-slot:header>
                <h2 class="text-base font-semibold tracking-tight text-destructive">Danger zone</h2>
                <p class="text-[13px] text-muted-foreground">Permanently delete your account and all workout data.</p>
            </x-slot:header>

            @include('profile.partials.delete-user-form')
        </x-ui.card>
    </div>
</x-app-layout>
