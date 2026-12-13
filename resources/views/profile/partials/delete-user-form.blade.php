<section class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
    <p class="text-[13px] text-muted-foreground">
        Once your account is deleted, all workouts, sets, templates, and body metrics are permanently removed.
    </p>

    <x-ui.button
        variant="destructive"
        class="shrink-0"
        x-data
        x-on:click.prevent="$dispatch('open-dialog', 'confirm-user-deletion')">
        Delete account
    </x-ui.button>

    <x-ui.dialog
        name="confirm-user-deletion"
        title="Delete account?"
        description="This action cannot be undone. Enter your password to permanently delete your account."
        :open="$errors->userDeletion->isNotEmpty()">
        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
            @csrf
            @method('delete')

            <x-ui.input
                id="delete-account-password"
                name="password"
                type="password"
                label="Password"
                placeholder="Enter your current password"
                :error="$errors->userDeletion->first('password')"
                autocomplete="current-password"
                required
            />

            <div class="flex justify-end gap-2 pt-2">
                <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'confirm-user-deletion')">
                    Cancel
                </x-ui.button>
                <x-ui.button type="submit" variant="destructive">
                    Delete account
                </x-ui.button>
            </div>
        </form>
    </x-ui.dialog>
</section>
