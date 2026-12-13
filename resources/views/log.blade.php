<x-app-layout>
    <x-slot:title>{{ $workout->name }}</x-slot:title>

    <div x-data="logPage(@js($data))" class="space-y-4 lg:space-y-6">

        {{-- Sticky session bar --}}
        <div class="sticky top-14 z-10 -mx-4 border-y border-border bg-background/95 px-4 py-3 backdrop-blur-sm lg:top-0 lg:-mx-8 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 flex-wrap items-center gap-2">
                    <span class="text-[13px] font-medium text-muted-foreground">{{ $workout->date->format('D, d M Y') }}</span>
                    <x-ui.badge :variant="$workout->status === 'done' ? 'done' : 'pending'">{{ $workout->status }}</x-ui.badge>
                    <span x-show="totalSets > 0" x-cloak
                          class="rounded-full bg-muted px-2.5 py-0.5 font-mono text-xs font-medium tabular-nums text-muted-foreground"
                          x-text="`${doneSets}/${totalSets} sets`"></span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 text-xs text-muted-foreground" x-show="pending > 0" x-cloak>
                        Saving…
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-[var(--success-fg)]" x-show="justSaved && pending === 0 && !saveError" x-cloak>
                        <x-ui.icon name="check" class="size-3.5" /> Saved
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-destructive" x-show="saveError" x-cloak>
                        <x-ui.icon name="alert-circle" class="size-3.5" /> Save failed
                    </span>

                    <div class="inline-flex items-center gap-1.5 rounded-md border border-border bg-card px-2.5 py-1">
                        <x-ui.icon name="clock" class="size-3.5 text-muted-foreground" />
                        <span class="font-mono text-base font-semibold tabular-nums" x-text="elapsed"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Inline error banner --}}
        <div x-show="saveError" x-cloak role="alert"
             class="flex items-center justify-between gap-3 rounded-lg border border-destructive/30 bg-[var(--danger-bg)] px-3.5 py-2.5 text-sm text-[var(--danger-fg)]">
            <div class="flex items-center gap-2">
                <x-ui.icon name="alert-circle" class="size-4 shrink-0" />
                <span>Couldn't save your latest changes. Check your connection and try again.</span>
            </div>
            <button type="button" @click="flush()" class="shrink-0 text-xs font-medium underline underline-offset-4">Retry</button>
        </div>

        {{-- Empty state --}}
        <x-ui.card class="text-center" x-show="exercises.length === 0" x-cloak>
            <div class="mx-auto flex max-w-xs flex-col items-center py-6">
                <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                    <x-ui.icon name="dumbbell" class="size-5" />
                </span>
                <p class="mt-3 text-sm font-medium">No exercises yet</p>
                <p class="mt-1 text-[13px] text-muted-foreground">Add your first exercise to start logging sets and reps.</p>
                <x-ui.button class="mt-4" x-on:click="$dispatch('open-dialog', 'add-exercise')">
                    <x-ui.icon name="plus" class="size-4" /> Add exercise
                </x-ui.button>
            </div>
        </x-ui.card>

        {{-- Exercise cards --}}
        <div class="space-y-4">
            <template x-for="ex in exercises" :key="ex.id">
                <x-ui.card>
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-base font-semibold tracking-tight" x-text="ex.name"></h3>
                            <p class="mt-0.5 font-mono text-xs tabular-nums text-muted-foreground"
                               x-text="`${ex.sets.filter(s => s.is_done).length}/${ex.sets.length} sets completed`"></p>
                        </div>
                        <button type="button"
                            x-on:click="confirmRemoveExercise(ex)"
                            aria-label="Remove exercise"
                            class="grid size-11 shrink-0 cursor-pointer place-items-center rounded-md text-muted-foreground transition-colors duration-150 hover:bg-accent hover:text-destructive focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                            <x-ui.icon name="trash-2" class="size-4" />
                        </button>
                    </div>

                    {{-- Set table header --}}
                    <div class="mb-1 grid grid-cols-[1.75rem_minmax(0,1fr)_4.25rem_4.75rem_2.75rem] items-center gap-2 border-b border-border pb-2 text-[11px] font-medium uppercase tracking-wider text-muted-foreground sm:grid-cols-[2.25rem_minmax(0,1fr)_5.5rem_6rem_3rem]">
                        <span>Set</span>
                        <span>Previous</span>
                        <span class="text-center">Reps</span>
                        <span class="text-center">Kg</span>
                        <span class="text-center">Done</span>
                    </div>

                    {{-- Set rows --}}
                    <div class="divide-y divide-border">
                        <template x-for="set in ex.sets" :key="set.id">
                            <div class="-mx-2 grid grid-cols-[1.75rem_minmax(0,1fr)_4.25rem_4.75rem_2.75rem] items-center gap-2 rounded-md px-2 py-2 transition-colors duration-150 sm:grid-cols-[2.25rem_minmax(0,1fr)_5.5rem_6rem_3rem]"
                                 :class="set.is_done ? 'bg-muted/50' : ''">
                                <span class="font-mono text-sm font-medium tabular-nums text-muted-foreground" x-text="set.set_number"></span>

                                <span class="flex min-w-0 items-center gap-1.5">
                                    <span class="truncate font-mono text-xs tabular-nums text-muted-foreground" x-text="ex.previous[set.set_number] ?? '–'"></span>
                                    <span x-show="set.is_pr" x-cloak
                                          class="inline-flex shrink-0 items-center gap-0.5 rounded-full bg-primary px-1.5 py-0.5 text-[10px] font-semibold tracking-tight text-primary-foreground">
                                        PR
                                    </span>
                                </span>

                                <input type="number" inputmode="numeric" min="0" placeholder="0"
                                    :aria-label="`Set ${set.set_number} reps`"
                                    x-init="$el.value = set.reps || ''"
                                    @input="set.reps = parseInt($event.target.value) || 0; queueSave(set)"
                                    class="h-12 w-full rounded-md border border-input bg-background text-center font-mono text-base tabular-nums transition-colors duration-150 placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">

                                <input type="number" inputmode="decimal" min="0" step="0.5" placeholder="0"
                                    :aria-label="`Set ${set.set_number} weight in kg`"
                                    x-init="$el.value = set.weight_kg || ''"
                                    @input="set.weight_kg = parseFloat($event.target.value) || 0; queueSave(set)"
                                    class="h-12 w-full rounded-md border border-input bg-background text-center font-mono text-base tabular-nums transition-colors duration-150 placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">

                                <label class="grid size-11 cursor-pointer place-items-center justify-self-center">
                                    <input type="checkbox" class="peer sr-only"
                                        :aria-label="`Mark set ${set.set_number} done`"
                                        x-init="$el.checked = set.is_done"
                                        @change="toggle(set, $event.target.checked)">
                                    <span class="grid size-9 place-items-center rounded-md border border-input bg-background transition-colors duration-150 peer-checked:border-primary peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-ring [&>svg]:opacity-0 peer-checked:[&>svg]:opacity-100">
                                        <x-ui.icon name="check" class="size-5 text-primary-foreground" />
                                    </span>
                                </label>
                            </div>
                        </template>
                    </div>

                    <div class="mt-3 flex gap-2 pt-1">
                        <x-ui.button variant="outline" class="flex-1" x-on:click="addSet(ex)">
                            <x-ui.icon name="plus" class="size-4" /> Add set
                        </x-ui.button>
                        <x-ui.button variant="ghost" x-on:click="removeLastSet(ex)" x-bind:disabled="ex.sets.length === 0">
                            Remove last
                        </x-ui.button>
                    </div>
                </x-ui.card>
            </template>
        </div>

        {{-- Bottom workout actions --}}
        <div class="space-y-2.5 pt-2">
            <x-ui.button variant="outline" size="lg" class="w-full" x-on:click="$dispatch('open-dialog', 'add-exercise')">
                <x-ui.icon name="plus" class="size-4" /> Add exercise
            </x-ui.button>

            <x-ui.button variant="ghost" class="w-full" x-on:click="$dispatch('open-dialog', 'save-template')"
                x-show="exercises.length > 0" x-cloak>
                <x-ui.icon name="bookmark" class="size-4" /> Save as template
            </x-ui.button>

            @if ($workout->status === 'pending')
                <form method="POST" action="{{ route('workouts.finish', $workout) }}" @submit.prevent="finish($el)" class="pt-1">
                    @csrf
                    <x-ui.button type="submit" size="lg" class="w-full" x-bind:disabled="finishing">
                        <x-ui.icon name="check-circle-2" class="size-4" />
                        <span x-text="finishing ? 'Finishing workout…' : 'Finish workout'"></span>
                    </x-ui.button>
                </form>
            @endif
        </div>

        {{-- Add exercise dialog --}}
        <x-ui.dialog name="add-exercise" title="Add exercise" description="Choose an exercise to add to this workout.">
            <form method="POST" action="{{ route('workouts.exercises.store', $workout) }}" class="space-y-4">
                @csrf
                <x-ui.select label="Exercise" name="exercise_id" :options="$exerciseOptions" placeholder="Choose exercise" />
                <div class="flex justify-end gap-2 pt-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'add-exercise')">Cancel</x-ui.button>
                    <x-ui.button type="submit">Add exercise</x-ui.button>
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
                    <x-ui.button type="submit">Save template</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>

        {{-- Remove exercise dialog --}}
        <x-ui.dialog name="remove-exercise" title="Remove exercise?">
            <div class="space-y-4">
                <p class="text-sm text-muted-foreground">
                    <span class="font-medium text-foreground" x-text="pendingRemove?.name"></span>
                    and all of its logged sets will be removed from this workout.
                </p>
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'remove-exercise')">Cancel</x-ui.button>
                    <x-ui.button variant="destructive" x-on:click="executeRemoveExercise()">Remove</x-ui.button>
                </div>
            </div>
        </x-ui.dialog>

        {{-- Spacer for sticky rest timer --}}
        <div x-show="restEnd" x-cloak class="h-24"></div>

        {{-- Rest timer bar --}}
        <div x-show="restEnd" x-cloak
            class="fixed inset-x-0 bottom-[calc(3.5rem+env(safe-area-inset-bottom))] z-40 border-t border-border bg-background/95 backdrop-blur-sm lg:bottom-0 lg:left-60">
            <div class="h-1 w-full bg-muted">
                <div class="h-full bg-primary transition-all duration-150" :style="`width: ${restPct}%`"></div>
            </div>
            <div class="mx-auto flex max-w-6xl items-center gap-3 px-4 py-3 lg:px-8">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-muted-foreground" x-text="restLeft > 0 ? 'Rest timer' : 'Rest complete'"></p>
                    <p class="font-mono text-2xl font-semibold tracking-tight tabular-nums" x-text="restClock"></p>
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
                justSaved: false,
                savedTimer: null,
                saveError: false,
                finishing: false,
                pendingRemove: null,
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

                get totalSets() {
                    return this.exercises.reduce((sum, ex) => sum + ex.sets.length, 0);
                },

                get doneSets() {
                    return this.exercises.reduce((sum, ex) => sum + ex.sets.filter((s) => s.is_done).length, 0);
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

                markSaved() {
                    this.justSaved = true;
                    clearTimeout(this.savedTimer);
                    this.savedTimer = setTimeout(() => { this.justSaved = false; }, 2000);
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
                    this.saveError = false;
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
                        this.markSaved();
                    } catch (e) {
                    } finally {
                        this.pending--;
                    }
                },

                async flush() {
                    const dirty = this.exercises.flatMap((e) => e.sets).filter((s) => this.timers[s.id]);
                    await Promise.all(dirty.map((s) => this.save(s)));
                    while (this.pending > 0) await new Promise((r) => setTimeout(r, 50));
                },

                async addSet(ex) {
                    try {
                        const created = await this.api('POST', cfg.setsUrl, { workout_exercise_id: ex.id });
                        ex.sets.push(created);
                        this.markSaved();
                    } catch (e) {}
                },

                async removeLastSet(ex) {
                    const last = ex.sets[ex.sets.length - 1];
                    if (!last) return;
                    clearTimeout(this.timers[last.id]);
                    delete this.timers[last.id];
                    try {
                        await this.api('DELETE', `${cfg.setsUrl}/${last.id}`);
                        ex.sets.pop();
                        this.markSaved();
                    } catch (e) {}
                },

                confirmRemoveExercise(ex) {
                    this.pendingRemove = ex;
                    this.$dispatch('open-dialog', 'remove-exercise');
                },

                async executeRemoveExercise() {
                    const ex = this.pendingRemove;
                    if (!ex) return;
                    this.$dispatch('close-dialog', 'remove-exercise');
                    try {
                        await this.api('DELETE', `${cfg.exercisesUrl}/${ex.id}`);
                        this.exercises = this.exercises.filter((e) => e.id !== ex.id);
                        this.pendingRemove = null;
                    } catch (e) {}
                },

                async finish(form) {
                    this.finishing = true;
                    await this.flush();
                    form.submit();
                },
            }));
        });
    </script>
</x-app-layout>
