<x-app-layout>
    <x-slot:title>{{ $workout->name }}</x-slot:title>

    <div x-data="logPage(@js($data))" class="space-y-4 lg:space-y-6">

        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <p class="text-[13px] text-muted-foreground">{{ $workout->date->format('D, d M Y') }}</p>
                <x-ui.badge :variant="$workout->status === 'done' ? 'done' : 'pending'">{{ $workout->status }}</x-ui.badge>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-muted-foreground" x-show="pending > 0" x-cloak>Saving…</span>
                <span class="text-xs text-destructive" x-show="saveError" x-cloak>Couldn’t save. Check your connection.</span>
                <span class="font-mono text-lg font-semibold tabular-nums" x-text="elapsed"></span>
            </div>
        </div>

        {{-- Empty state --}}
        <x-ui.card class="text-center" x-show="exercises.length === 0" x-cloak>
            <p class="text-sm text-muted-foreground">No exercises yet.</p>
        </x-ui.card>

        {{-- Exercises --}}
        <template x-for="ex in exercises" :key="ex.id">
            <x-ui.card>
                <div class="mb-3 flex items-center justify-between gap-2">
                    <h3 class="text-base font-semibold" x-text="ex.name"></h3>
                    <button type="button" x-on:click="removeExercise(ex)" aria-label="Remove exercise"
                        class="grid size-10 place-items-center rounded-md text-muted-foreground transition-colors duration-150 hover:bg-accent hover:text-accent-foreground">
                        <x-ui.icon name="x" class="size-4" />
                    </button>
                </div>

                <div class="mb-1 grid grid-cols-[2rem_1fr_4.5rem_5rem_2.75rem] items-center gap-2 text-xs text-muted-foreground">
                    <span>Set</span>
                    <span>Previous</span>
                    <span class="text-center">Reps</span>
                    <span class="text-center">Kg</span>
                    <span class="text-center">Done</span>
                </div>

                <div class="divide-y divide-border">
                    <template x-for="set in ex.sets" :key="set.id">
                        <div class="grid grid-cols-[2rem_1fr_4.5rem_5rem_2.75rem] items-center gap-2 py-2">
                            <span class="font-mono text-sm tabular-nums" x-text="set.set_number"></span>
                            <span class="flex min-w-0 items-center gap-2">
                            <span class="truncate font-mono text-xs text-muted-foreground" x-text="ex.previous[set.set_number] ?? '–'"></span>
                            <span x-show="set.is_pr" x-cloak
                                class="shrink-0 rounded-full bg-primary px-1.5 py-0.5 text-[10px] font-semibold text-primary-foreground">PR</span>
                        </span>

                            <input type="number" inputmode="numeric" min="0" placeholder="0"
                                x-init="$el.value = set.reps || ''"
                                @input="set.reps = parseInt($event.target.value) || 0; queueSave(set)"
                                class="h-12 w-full rounded-md border border-input bg-transparent text-center font-mono text-base tabular-nums placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">

                            <input type="number" inputmode="decimal" min="0" step="0.5" placeholder="0"
                                x-init="$el.value = set.weight_kg || ''"
                                @input="set.weight_kg = parseFloat($event.target.value) || 0; queueSave(set)"
                                class="h-12 w-full rounded-md border border-input bg-transparent text-center font-mono text-base tabular-nums placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">

                            <label class="grid size-11 cursor-pointer place-items-center">
                                <input type="checkbox" class="peer sr-only"
                                    x-init="$el.checked = set.is_done"
                                    @change="toggle(set, $event.target.checked)">
                                <span class="grid size-8 place-items-center rounded-[4px] border border-input transition-colors duration-150 peer-checked:border-primary peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-ring [&>svg]:opacity-0 peer-checked:[&>svg]:opacity-100">
                                    <x-ui.icon name="check" class="size-5 text-primary-foreground" />
                                </span>
                            </label>
                        </div>
                    </template>
                </div>

                <div class="mt-3 flex gap-2">
                    <x-ui.button variant="outline" class="flex-1" x-on:click="addSet(ex)">
                        <x-ui.icon name="plus" class="size-4" /> Add set
                    </x-ui.button>
                    <x-ui.button variant="ghost" x-on:click="removeLastSet(ex)" x-bind:disabled="ex.sets.length === 0">
                        Remove last
                    </x-ui.button>
                </div>
            </x-ui.card>
        </template>

        <x-ui.button variant="outline" size="lg" class="w-full" x-on:click="$dispatch('open-dialog', 'add-exercise')">
            <x-ui.icon name="plus" class="size-4" /> Add exercise
        </x-ui.button>

        <x-ui.button variant="ghost" class="w-full" x-on:click="$dispatch('open-dialog', 'save-template')"
            x-show="exercises.length > 0">
            Save as template
        </x-ui.button>

        @if ($workout->status === 'pending')
            <form method="POST" action="{{ route('workouts.finish', $workout) }}" @submit.prevent="finish($el)">
                @csrf
                <x-ui.button type="submit" size="lg" class="w-full">Finish workout</x-ui.button>
            </form>
        @endif

        {{-- Add exercise dialog --}}
        <x-ui.dialog name="add-exercise" title="Add exercise">
            <form method="POST" action="{{ route('workouts.exercises.store', $workout) }}" class="space-y-4">
                @csrf
                <x-ui.select label="Exercise" name="exercise_id" :options="$exerciseOptions" placeholder="Choose exercise" />
                <div class="flex justify-end gap-2 pt-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'add-exercise')">Cancel</x-ui.button>
                    <x-ui.button type="submit">Add</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>

        {{-- Save as template dialog --}}
        <x-ui.dialog name="save-template" title="Save as template" description="Reuse this exercise list in future workouts.">
            <form method="POST" action="{{ route('templates.store', $workout) }}" class="space-y-4">
                @csrf
                <x-ui.input id="tpl-name" label="Template name" name="name" :value="$workout->name" required />
                <div class="flex justify-end gap-2 pt-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'save-template')">Cancel</x-ui.button>
                    <x-ui.button type="submit">Save</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>

        <div x-show="restEnd" x-cloak class="h-20"></div>

        <div x-show="restEnd" x-cloak
            class="fixed inset-x-0 bottom-[calc(3.5rem+env(safe-area-inset-bottom))] z-40 border-t border-border bg-background lg:bottom-0 lg:left-60">
            <div class="h-1 bg-muted">
                <div class="h-full bg-primary" :style="`width: ${restPct}%`"></div>
            </div>
            <div class="mx-auto flex max-w-6xl items-center gap-3 px-4 py-3 lg:px-8">
                <div class="min-w-0 flex-1">
                    <p class="text-xs text-muted-foreground" x-text="restLeft > 0 ? 'Rest' : 'Rest over'"></p>
                    <p class="font-mono text-2xl font-semibold tabular-nums" x-text="restClock"></p>
                </div>
                <x-ui.button variant="outline" x-on:click="addRest()">+15s</x-ui.button>
                <x-ui.button x-on:click="skipRest()">Skip</x-ui.button>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('logPage', (cfg) => ({
                exercises: cfg.exercises,
                startedAt: cfg.startedAt,
                finishedAt: cfg.finishedAt,
                now: Date.now(),
                timers: {},
                pending: 0,
                saveError: false,
                restEnd: null,
                restTotal: 90,

               init() {
                    setInterval(() => (this.now = Date.now()), 1000);

                    this.$watch('restLeft', (v) => {
                        if (this.restEnd && v === 0) {
                            if (navigator.vibrate) navigator.vibrate([200, 100, 200]);
                            setTimeout(() => {
                                if (this.restEnd && this.restLeft === 0) this.restEnd = null;
                            }, 3000);
                        }
                    });
                },

                get elapsed() {
                    if (!this.startedAt) return '00:00';
                    const end = this.finishedAt ? this.finishedAt * 1000 : this.now;
                    const s = Math.max(0, Math.floor((end - this.startedAt * 1000) / 1000));
                    const p = (n) => String(n).padStart(2, '0');
                    const h = Math.floor(s / 3600);
                    return (h ? p(h) + ':' : '') + p(Math.floor((s % 3600) / 60)) + ':' + p(s % 60);
                },

                toggle(set, checked) {
                    set.is_done = checked;
                    this.save(set);
                    if (checked && !this.finishedAt) this.startRest();
                },

                startRest() {
                    this.now = Date.now();
                    this.restTotal = 90;
                    this.restEnd = this.now + this.restTotal * 1000;
                },

                addRest() {
                    this.now = Date.now();
                    if (this.restLeft === 0) {
                        this.restTotal = 15;
                        this.restEnd = this.now + 15000;
                    } else {
                        this.restTotal += 15;
                        this.restEnd += 15000;
                    }
                },

                skipRest() {
                    this.restEnd = null;
                },
                                
                get restLeft() {
                    if (!this.restEnd) return 0;
                    return Math.max(0, Math.ceil((this.restEnd - this.now) / 1000));
                },

                get restClock() {
                    const m = Math.floor(this.restLeft / 60);
                    return m + ':' + String(this.restLeft % 60).padStart(2, '0');
                },

                get restPct() {
                    return this.restTotal > 0 ? (this.restLeft / this.restTotal) * 100 : 0;
                },

                async api(method, url, body) {
                    const res = await fetch(url, {
                        method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: body ? JSON.stringify(body) : undefined,
                    });
                    if (!res.ok) {
                        this.saveError = true;
                        throw new Error(res.status);
                    }
                    return res.status === 204 ? null : res.json();
                },

                queueSave(set) {
                    clearTimeout(this.timers[set.id]);
                    this.timers[set.id] = setTimeout(() => this.save(set), 500);
                },

                async save(set) {
                    clearTimeout(this.timers[set.id]);
                    delete this.timers[set.id];
                    this.pending++;
                    try {
                        await this.api('PUT', `${cfg.setsUrl}/${set.id}`, {
                            reps: set.reps,
                            weight_kg: set.weight_kg,
                            is_done: set.is_done,
                        });
                        this.saveError = false;
                    } catch (e) {
                    } finally {
                        this.pending--;
                    }
                },

                toggle(set, checked) {
                    set.is_done = checked;
                    this.save(set);
                },

                async flush() {
                    const dirty = this.exercises.flatMap((e) => e.sets).filter((s) => this.timers[s.id]);
                    await Promise.all(dirty.map((s) => this.save(s)));
                    while (this.pending > 0) await new Promise((r) => setTimeout(r, 50));
                },

                async addSet(ex) {
                    const created = await this.api('POST', cfg.setsUrl, { workout_exercise_id: ex.id });
                    ex.sets.push(created);
                },

                async removeLastSet(ex) {
                    const last = ex.sets[ex.sets.length - 1];
                    if (!last) return;
                    clearTimeout(this.timers[last.id]);
                    delete this.timers[last.id];
                    await this.api('DELETE', `${cfg.setsUrl}/${last.id}`);
                    ex.sets.pop();
                },

                async removeExercise(ex) {
                    if (!confirm(`Remove ${ex.name} and its sets?`)) return;
                    await this.api('DELETE', `${cfg.exercisesUrl}/${ex.id}`);
                    this.exercises = this.exercises.filter((e) => e.id !== ex.id);
                },

                async finish(form) {
                    await this.flush();
                    form.submit();
                },
            }));
        });
    </script>
</x-app-layout>