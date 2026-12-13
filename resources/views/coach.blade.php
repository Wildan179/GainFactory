<x-app-layout>
    <x-slot:title>AI Coach</x-slot:title>

    <div x-data="coachChat(@js($messages), @js(route('coach.message')))" class="mx-auto max-w-3xl">
        <x-ui.card padding="none">
            {{-- Header strip --}}
            <div class="flex items-center justify-between gap-3 border-b border-border px-4 py-3 lg:px-6">
                <div class="flex items-center gap-2.5">
                    <span class="grid size-8 place-items-center rounded-md border border-border bg-background text-primary">
                        <x-ui.icon name="sparkles" class="size-4" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold leading-none">Training coach</p>
                        <p class="mt-1 text-xs text-muted-foreground">Context-aware from your sessions, PRs, and body weight</p>
                    </div>
                </div>
            </div>

            {{-- Messages --}}
            <div x-ref="scroller" class="h-[52vh] min-h-[280px] space-y-3 overflow-y-auto p-4 lg:h-[58vh] lg:p-6">
                <div x-show="messages.length === 0" x-cloak class="flex h-full flex-col items-center justify-center py-8 text-center">
                    <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                        <x-ui.icon name="message-square" class="size-5" />
                    </span>
                    <p class="mt-3 text-sm font-medium">Ask about your training</p>
                    <p class="mt-1 max-w-sm text-[13px] text-muted-foreground">
                        Get feedback on weekly volume, progressive overload, recovery, or your next workout.
                    </p>
                </div>

                <template x-for="(m, i) in messages" :key="i">
                    <div class="flex" :class="m.role === 'user' ? 'justify-end' : 'justify-start'">
                        <div class="max-w-[85%] whitespace-pre-wrap break-words rounded-2xl px-4 py-2.5 text-sm leading-relaxed sm:max-w-[78%]"
                             :class="m.role === 'user'
                                ? 'rounded-tr-sm bg-primary text-primary-foreground'
                                : (m.error
                                    ? 'rounded-tl-sm border border-destructive/30 bg-[var(--danger-bg)] text-[var(--danger-fg)]'
                                    : 'rounded-tl-sm border border-border bg-background text-foreground')"
                             x-text="m.content"></div>
                    </div>
                </template>

                <div x-show="loading" x-cloak class="flex justify-start">
                    <div class="flex items-center gap-1.5 rounded-2xl rounded-tl-sm border border-border bg-background px-4 py-3">
                        <span class="size-1.5 animate-pulse rounded-full bg-muted-foreground"></span>
                        <span class="size-1.5 animate-pulse rounded-full bg-muted-foreground [animation-delay:150ms]"></span>
                        <span class="size-1.5 animate-pulse rounded-full bg-muted-foreground [animation-delay:300ms]"></span>
                    </div>
                </div>
            </div>

            {{-- Input --}}
            <div class="border-t border-border bg-card p-4 lg:p-5">
                <div class="mb-3 flex flex-wrap gap-2">
                    @foreach (['Review my week', 'When should I add weight?', 'Suggest my next session'] as $chip)
                        <button type="button" x-on:click="send(@js($chip))" :disabled="loading"
                            class="min-h-10 cursor-pointer rounded-full border border-input bg-background px-3.5 text-xs font-medium text-foreground transition-colors duration-150 hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 sm:text-sm">
                            {{ $chip }}
                        </button>
                    @endforeach
                </div>

                <form @submit.prevent="send(input)" class="flex gap-2">
                    <input type="text" x-model="input" maxlength="500" placeholder="Ask your coach..." aria-label="Message"
                        class="h-11 min-w-0 flex-1 rounded-md border border-input bg-background px-3.5 text-sm placeholder:text-muted-foreground transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    <x-ui.button type="submit" x-bind:disabled="loading || !input.trim()">
                        <x-ui.icon name="send" class="size-4" />
                        <span class="hidden sm:inline">Send</span>
                    </x-ui.button>
                </form>

                <p class="mt-2.5 text-xs text-muted-foreground">AI advice isn't a substitute for a coach or doctor.</p>
            </div>
        </x-ui.card>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('coachChat', (initial, url) => ({
                messages: initial,
                input: '',
                loading: false,

                init() {
                    this.scroll();
                },

                scroll() {
                    this.$nextTick(() => {
                        this.$refs.scroller.scrollTop = this.$refs.scroller.scrollHeight;
                    });
                },

                async send(text) {
                    text = (text || '').trim();
                    if (!text || this.loading) return;

                    this.messages.push({ role: 'user', content: text });
                    this.input = '';
                    this.loading = true;
                    this.scroll();

                    try {
                        const res = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                            body: JSON.stringify({ message: text }),
                        });

                        if (res.status === 429) {
                            throw new Error('You reached the limit of 20 messages per hour. Try again later.');
                        }
                        const data = await res.json().catch(() => ({}));
                        if (!res.ok) {
                            throw new Error(data.message || 'Something went wrong. Please try again.');
                        }
                        this.messages.push({ role: 'assistant', content: data.reply });
                    } catch (e) {
                        this.messages.push({
                            role: 'assistant',
                            error: true,
                            content: e.message || 'Network error. Please try again.',
                        });
                    } finally {
                        this.loading = false;
                        this.scroll();
                    }
                },
            }));
        });
    </script>
</x-app-layout>
