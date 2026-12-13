@php
    $themes = [
        ['key' => 'zinc', 'label' => 'Zinc', 'description' => 'Default neutral'],
        ['key' => 'crimson', 'label' => 'Crimson', 'description' => 'Bold red accent'],
        ['key' => 'green', 'label' => 'Green', 'description' => 'Emerald accent'],
    ];
@endphp

<div x-data="{
        theme: @js($user->theme ?? 'zinc'),
        mode: @js($user->color_mode ?? 'light'),
        saving: false,
        saved: false,
        error: null,
        saveTimer: null,
        apply(nextTheme, nextMode) {
            this.theme = nextTheme;
            this.mode = nextMode;
            document.documentElement.dataset.theme = nextTheme;
            document.documentElement.dataset.mode = nextMode;
            window.dispatchEvent(new CustomEvent('theme-changed'));
            this.persist();
        },
        async persist() {
            this.saving = true;
            this.saved = false;
            this.error = null;
            clearTimeout(this.saveTimer);

            try {
                const res = await fetch(@js(route('profile.theme')), {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({
                        theme: this.theme,
                        color_mode: this.mode,
                    }),
                });

                if (!res.ok) {
                    const data = await res.json().catch(() => ({}));
                    throw new Error(data.message || `Could not save appearance (${res.status}).`);
                }

                this.saved = true;
                this.saveTimer = setTimeout(() => { this.saved = false; }, 2000);
            } catch (e) {
                this.error = e.message || 'Could not save appearance preferences. Please try again.';
            } finally {
                this.saving = false;
            }
        }
    }"
    class="space-y-6">

    {{-- Color mode --}}
    <div class="space-y-2">
        <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-medium">Color mode</span>
            <span x-show="saving" x-cloak class="text-xs text-muted-foreground">Saving…</span>
            <span x-show="saved && !saving" x-cloak class="inline-flex items-center gap-1 text-xs font-medium text-[var(--success-fg)]">
                <x-ui.icon name="check" class="size-3.5" /> Saved
            </span>
        </div>

        <div class="inline-grid w-full grid-cols-2 rounded-md bg-muted p-1 sm:w-auto sm:min-w-64" role="radiogroup" aria-label="Color mode">
            <button type="button"
                role="radio"
                :aria-checked="mode === 'light'"
                @click="apply(theme, 'light')"
                :class="mode === 'light' ? 'bg-background text-foreground' : 'text-muted-foreground hover:text-foreground'"
                class="flex min-h-10 items-center justify-center gap-2 rounded-sm px-3 text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                <x-ui.icon name="sun" class="size-4" />
                <span>Light</span>
            </button>
            <button type="button"
                role="radio"
                :aria-checked="mode === 'dark'"
                @click="apply(theme, 'dark')"
                :class="mode === 'dark' ? 'bg-background text-foreground' : 'text-muted-foreground hover:text-foreground'"
                class="flex min-h-10 items-center justify-center gap-2 rounded-sm px-3 text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                <x-ui.icon name="moon" class="size-4" />
                <span>Dark</span>
            </button>
        </div>
    </div>

    {{-- Theme selector --}}
    <div class="space-y-2">
        <span class="block text-sm font-medium">Theme</span>
        <div class="grid gap-3 sm:grid-cols-3" role="radiogroup" aria-label="Theme">
            @foreach ($themes as $t)
                <button type="button"
                    role="radio"
                    :aria-checked="theme === '{{ $t['key'] }}'"
                    @click="apply('{{ $t['key'] }}', mode)"
                    :class="theme === '{{ $t['key'] }}' ? 'border-primary bg-accent/50 ring-1 ring-primary' : 'border-border bg-background hover:bg-accent/40'"
                    class="flex min-h-11 flex-col gap-3 rounded-lg border p-3 text-left transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    {{-- Token-driven preview swatch --}}
                    <div data-theme="{{ $t['key'] }}" :data-mode="mode"
                         class="flex w-full items-center gap-2 rounded-md border border-border bg-background p-2">
                        <span class="size-5 shrink-0 rounded-full bg-primary"></span>
                        <div class="min-w-0 flex-1 space-y-1">
                            <span class="block h-2 w-3/4 rounded-sm bg-foreground/80"></span>
                            <span class="block h-1.5 w-1/2 rounded-sm bg-muted-foreground/50"></span>
                        </div>
                    </div>

                    <div class="flex w-full items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-medium">{{ $t['label'] }}</p>
                            <p class="text-xs text-muted-foreground">{{ $t['description'] }}</p>
                        </div>
                        <span class="grid size-5 shrink-0 place-items-center rounded-full border transition-colors duration-150"
                              :class="theme === '{{ $t['key'] }}' ? 'border-primary bg-primary text-primary-foreground' : 'border-input'">
                            <x-ui.icon name="check" class="size-3" x-show="theme === '{{ $t['key'] }}'" x-cloak />
                        </span>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Inline save error --}}
    <div x-show="error" x-cloak role="alert"
         class="flex items-center justify-between gap-3 rounded-md bg-[var(--danger-bg)] px-3 py-2 text-sm text-[var(--danger-fg)]">
        <span x-text="error"></span>
        <button type="button" @click="persist()" class="shrink-0 text-xs font-medium underline underline-offset-4">
            Retry
        </button>
    </div>
</div>
