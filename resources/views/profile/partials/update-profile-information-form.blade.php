<section>
    <div>
        <h3 class="text-sm font-semibold">Profile information</h3>
        <p class="mt-1 text-[13px] text-muted-foreground">Update your account's display name and email address.</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('patch')

        <x-ui.input
            id="name"
            name="name"
            type="text"
            label="Name"
            :value="old('name', $user->name)"
            required
            autocomplete="name"
        />

        <div class="space-y-2">
            <x-ui.input
                id="email"
                name="email"
                type="email"
                label="Email"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="rounded-md border border-border bg-muted/60 px-3 py-2 text-[13px]">
                    <p class="text-foreground">
                        Your email address is unverified.
                        <button form="send-verification"
                            class="font-medium underline underline-offset-4 transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                            Re-send verification email
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 text-xs font-medium text-[var(--success-fg)]">
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-1">
            <x-ui.button type="submit">Save changes</x-ui.button>

            @if (session('status') === 'profile-updated')
                <span x-data="{ show: true }"
                      x-show="show"
                      x-init="setTimeout(() => show = false, 2500)"
                      class="inline-flex items-center gap-1.5 text-xs font-medium text-[var(--success-fg)]">
                    <x-ui.icon name="check" class="size-3.5" /> Saved
                </span>
            @endif
        </div>
    </form>
</section>
