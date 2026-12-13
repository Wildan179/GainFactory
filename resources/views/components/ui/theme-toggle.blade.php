<button type="button"
    x-data="{
        dark: document.documentElement.dataset.mode === 'dark',
        toggle() {
            this.dark = !this.dark;
            const mode = this.dark ? 'dark' : 'light';
            document.documentElement.dataset.mode = mode;
            window.dispatchEvent(new CustomEvent('theme-changed'));
            if (this.$el.dataset.url) {
                fetch(this.$el.dataset.url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({ color_mode: mode }),
                });
            }
        }
    }"
    @click="toggle()"
    @if(auth()->check()) data-url="{{ route('profile.theme') }}" @endif
    aria-label="Toggle theme"
    {{ $attributes->class('inline-flex size-11 items-center justify-center rounded-md text-foreground transition-colors duration-150 hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring') }}>
    <x-ui.icon name="sun" x-show="dark" />
    <x-ui.icon name="moon" x-show="!dark" />
</button>
