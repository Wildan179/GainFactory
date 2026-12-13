<x-app-layout>
    <x-slot:title>AI Coach</x-slot:title>

    <div x-data="coachChat(@js($messages), @js(route('coach.message')))" class="mx-auto max-w-3xl">
        <x-ui.card class="!p-0">
            {{-- Messages --}}
            <div x-ref="scroller" class="h-[55vh] space-y-3 overflow-y-auto p-4 lg:h-[60vh] lg:p-6">
                <p x-show="messages.length === 0" x-cloak class="py-10 text-center text-sm text-muted-foreground">
                    Ask about your training. The coach sees your recent sessions, PRs, and body weight.
                </p>

                <template x-for="(m, i) in messages" :key="i">
                    <div class="flex" :class="m.role === 'user' ? 'justify-end' : 'justify-start'">
                        <div class="max-w-[85%] whitespace-pre-wrap break-words rounded-lg px-3 py-2 text-sm"
                             :class="m.role === 'user'
                                ? 'bg-primary text-primary-foreground'
                                : (m.error ? 'border border-border bg-[var(--danger-bg)] text-[var(--danger-fg)]' : 'border border-border bg-card text-card-foreground')"
                             x-text="m.content"></div>
                    </div>
                </template>

                <div x-show="loading" x-cloak class="flex justify-start">
                    <div class="flex items-center gap-1 rounded-lg border border-border bg-card px-3 py-3">
                        <span class="size-1.5 animate-bounce rounded-full bg-muted-foreground"></span>
                        <span class="size-1.5 animate-bounce rounded-full bg-muted-foreground [animation-delay:150ms]"></span>
                        <span class="size-1.5 animate-bounce rounded-full bg-muted-foreground [animation-delay:300ms]"></span>
                    </div>
                </div>
            </div>

            {{-- Input --}}
            <div class="border-t border-border p-4 lg:p-6">
                <div class="mb-3 flex flex-wrap gap-2">
                    @foreach (['Review my week', 'When should I add weight?', 'Suggest my next session'] as $chip)
                        <button type="button" x-on:click="send(@js($chip))" :disabled="loading"
                            class="h-9 rounded-full border border-input px-3 text-sm transition-colors duration-150 hover:bg-accent disabled:opacity-50">
                            {{ $chip }}
                        </button>
                    @endforeach
                </div>

                <form @submit.prevent="send(input)" class="flex gap-2">
                    <input type="text" x-model="input" maxlength="500" placeholder="Ask your coach..." aria-label="Message"
                        class="h-10 min-w-0 flex-1 rounded-md border border-input bg-transparent px-3 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    <x-ui.button type="submit" x-bind:disabled="loading || !input.trim()">Send</x-ui.button>
                </form>

                <p class="mt-3 text-xs text-muted-foreground">AI advice isn't a substitute for a coach or doctor.</p>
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