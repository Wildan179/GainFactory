<section>
    <div>
        <h3 class="text-sm font-semibold">Change password</h3>
        <p class="mt-1 text-[13px] text-muted-foreground">Use a long, unique password to keep your account secure.</p>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('put')

        <x-ui.input
            id="update_password_current_password"
            name="current_password"
            type="password"
            label="Current password"
            :error="$errors->updatePassword->first('current_password')"
            autocomplete="current-password"
        />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-ui.input
                id="update_password_password"
                name="password"
                type="password"
                label="New password"
                :error="$errors->updatePassword->first('password')"
                autocomplete="new-password"
            />

            <x-ui.input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                label="Confirm password"
                :error="$errors->updatePassword->first('password_confirmation')"
                autocomplete="new-password"
            />
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-1">
            <x-ui.button type="submit">Update password</x-ui.button>

            @if (session('status') === 'password-updated')
                <span x-data="{ show: true }"
                      x-show="show"
                      x-init="setTimeout(() => show = false, 2500)"
                      class="inline-flex items-center gap-1.5 text-xs font-medium text-[var(--success-fg)]">
                    <x-ui.icon name="check" class="size-3.5" /> Password updated
                </span>
            @endif
        </div>
    </form>
</section>
