<x-app-layout>
    <x-slot:title>Schedule</x-slot:title>

    <x-slot:actions>
        <x-ui.button class="w-full sm:w-auto" x-data x-on:click="$dispatch('open-dialog', 'add-workout')">
            <x-ui.icon name="plus" class="size-4" /> Add workout
        </x-ui.button>
    </x-slot:actions>

    <div x-data="{ w: { id: null, name: '', date: '' }, tpl: { id: null, name: '' } }">

        <x-ui.tabs :tabs="['list' => 'List', 'calendar' => 'Calendar', 'templates' => 'Templates']" :default="request()->has('month') ? 'calendar' : 'list'">

            {{-- LIST --}}
            <x-slot:list>
                @if ($upcoming->isEmpty() && $past->isEmpty())
                    <x-ui.card class="text-center">
                        <div class="mx-auto flex max-w-xs flex-col items-center py-8">
                            <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                                <x-ui.icon name="calendar" class="size-5" />
                            </span>
                            <p class="mt-3 text-sm font-medium">No workouts scheduled</p>
                            <p class="mt-1 text-[13px] text-muted-foreground">Create your first workout or start from a template.</p>
                            <x-ui.button class="mt-4" x-data x-on:click="$dispatch('open-dialog', 'add-workout')">
                                <x-ui.icon name="plus" class="size-4" /> Add workout
                            </x-ui.button>
                        </div>
                    </x-ui.card>
                @else
                    <div class="space-y-6">
                        @foreach (['Upcoming' => $upcoming, 'Past' => $past] as $heading => $group)
                            @if ($group->isNotEmpty())
                                <section>
                                    <div class="mb-2.5 flex items-center justify-between gap-2">
                                        <h2 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ $heading }}</h2>
                                        <span class="font-mono text-xs tabular-nums text-muted-foreground">{{ $group->count() }}</span>
                                    </div>
                                    <x-ui.card padding="none">
                                        <div class="divide-y divide-border px-4 lg:px-5">
                                            @foreach ($group as $w)
                                                <div class="flex items-center gap-3 py-3">
                                                    <a href="{{ route('workouts.show', $w) }}"
                                                       class="min-w-0 flex-1 rounded-md py-1 transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                                        <p class="truncate text-sm font-semibold">{{ $w->name }}</p>
                                                        <p class="mt-0.5 text-[13px] tabular-nums text-muted-foreground">
                                                            {{ $w->date->format('D, d M Y') }} · {{ $w->workout_exercises_count }} {{ Str::plural('exercise', $w->workout_exercises_count) }}
                                                        </p>
                                                    </a>

                                                    <x-ui.badge :variant="$w->status === 'done' ? 'done' : 'pending'">{{ $w->status }}</x-ui.badge>

                                                    <div x-data="{ menu: false }" class="relative"
                                                         @click.outside="menu = false" @keydown.escape="menu = false">
                                                        <button type="button" @click="menu = !menu" aria-label="Workout actions"
                                                            :aria-expanded="menu"
                                                            class="grid size-11 cursor-pointer place-items-center rounded-md text-muted-foreground transition-colors duration-150 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                                            <x-ui.icon name="more" class="size-4" />
                                                        </button>
                                                        <div x-show="menu" x-cloak role="menu"
                                                             class="absolute right-0 z-20 mt-1 w-36 rounded-md border border-border bg-background p-1 text-foreground">
                                                            <button type="button" role="menuitem"
                                                                @click="w = @js(['id' => $w->id, 'name' => $w->name, 'date' => $w->date->toDateString()]); menu = false; $dispatch('open-dialog', 'edit-workout')"
                                                                class="flex min-h-10 w-full cursor-pointer items-center gap-2 rounded-sm px-2.5 text-sm transition-colors duration-150 hover:bg-accent">
                                                                <x-ui.icon name="edit-2" class="size-3.5 text-muted-foreground" />
                                                                <span>Edit</span>
                                                            </button>
                                                            <button type="button" role="menuitem"
                                                                @click="w = @js(['id' => $w->id, 'name' => $w->name, 'date' => $w->date->toDateString()]); menu = false; $dispatch('open-dialog', 'delete-workout')"
                                                                class="flex min-h-10 w-full cursor-pointer items-center gap-2 rounded-sm px-2.5 text-sm text-destructive transition-colors duration-150 hover:bg-accent">
                                                                <x-ui.icon name="trash-2" class="size-3.5" />
                                                                <span>Delete</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </x-ui.card>
                                </section>
                            @endif
                        @endforeach
                    </div>
                @endif
            </x-slot:list>

            {{-- CALENDAR --}}
            <x-slot:calendar>
                <x-ui.card>
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <a href="{{ route('schedule', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}"
                           class="grid size-11 place-items-center rounded-md border border-transparent transition-colors duration-150 hover:border-border hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                           aria-label="Previous month">
                            <x-ui.icon name="chevron-left" class="size-4" />
                        </a>
                        <h3 class="text-base font-semibold tracking-tight">{{ $month->format('F Y') }}</h3>
                        <a href="{{ route('schedule', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}"
                           class="grid size-11 place-items-center rounded-md border border-transparent transition-colors duration-150 hover:border-border hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                           aria-label="Next month">
                            <x-ui.icon name="chevron-right" class="size-4" />
                        </a>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-medium uppercase tracking-wider text-muted-foreground">
                        @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dow)
                            <div class="py-1.5">{{ $dow }}</div>
                        @endforeach
                    </div>

                    <div class="mt-1 grid grid-cols-7 gap-1">
                        @for ($d = $gridStart->copy(); $d->lte($gridEnd); $d->addDay())
                            @php
                                $items = $byDate->get($d->toDateString(), collect());
                                $isCurrentMonth = $d->month === $month->month;
                                $isToday = $d->isToday();
                                $cls = 'flex min-h-12 flex-col items-center justify-center gap-1 rounded-md border text-sm tabular-nums transition-colors duration-150 sm:min-h-14 '
                                    . ($isCurrentMonth ? 'text-foreground ' : 'text-muted-foreground/45 ')
                                    . ($isToday ? 'border-primary/40 bg-accent font-semibold' : 'border-transparent');
                            @endphp
                            @if ($items->isNotEmpty())
                                <a href="{{ route('workouts.show', $items->first()) }}"
                                   title="{{ $items->pluck('name')->join(', ') }}"
                                   class="{{ $cls }} hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                    <span>{{ $d->day }}</span>
                                    <span class="flex h-1.5 gap-0.5">
                                        @foreach ($items->take(3) as $it)
                                            <span class="size-1.5 rounded-full {{ $it->status === 'done' ? 'bg-primary' : 'bg-muted-foreground/60' }}"></span>
                                        @endforeach
                                    </span>
                                </a>
                            @else
                                <div class="{{ $cls }}">
                                    <span>{{ $d->day }}</span>
                                    <span class="h-1.5"></span>
                                </div>
                            @endif
                        @endfor
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-4 border-t border-border pt-3 text-xs text-muted-foreground">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="size-1.5 rounded-full bg-primary"></span> Done
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="size-1.5 rounded-full bg-muted-foreground/60"></span> Pending
                        </span>
                    </div>
                </x-ui.card>
            </x-slot:calendar>

            {{-- TEMPLATES --}}
            <x-slot:templates>
                @if ($templateList->isEmpty())
                    <x-ui.card class="text-center">
                        <div class="mx-auto flex max-w-xs flex-col items-center py-8">
                            <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                                <x-ui.icon name="bookmark" class="size-5" />
                            </span>
                            <p class="mt-3 text-sm font-medium">No templates yet</p>
                            <p class="mt-1 text-[13px] text-muted-foreground">Save any logged workout as a template to reuse its exercises.</p>
                        </div>
                    </x-ui.card>
                @else
                    <div class="grid gap-4 sm:grid-cols-2 lg:gap-6">
                        @foreach ($templateList as $t)
                            <x-ui.card>
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="truncate text-base font-semibold tracking-tight">{{ $t->name }}</h3>
                                            <x-ui.badge variant="neutral">{{ $t->user_id ? 'Yours' : 'Built-in' }}</x-ui.badge>
                                        </div>
                                        <p class="mt-1 text-[13px] tabular-nums text-muted-foreground">
                                            {{ $t->templateExercises->count() }} {{ Str::plural('exercise', $t->templateExercises->count()) }}
                                        </p>
                                    </div>
                                    @if ($t->user_id === auth()->id())
                                        <button type="button"
                                            @click="tpl = @js(['id' => $t->id, 'name' => $t->name]); $dispatch('open-dialog', 'delete-template')"
                                            aria-label="Delete template"
                                            class="grid size-11 shrink-0 cursor-pointer place-items-center rounded-md text-muted-foreground transition-colors duration-150 hover:bg-accent hover:text-destructive focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                            <x-ui.icon name="trash-2" class="size-4" />
                                        </button>
                                    @endif
                                </div>
                                <ul class="mt-3 space-y-1.5 border-t border-border pt-3 text-sm text-muted-foreground">
                                    @foreach ($t->templateExercises as $te)
                                        <li class="flex items-center gap-2">
                                            <span class="font-mono text-xs tabular-nums text-muted-foreground/70">{{ $loop->iteration }}.</span>
                                            <span class="truncate">{{ $te->exercise->name }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </x-ui.card>
                        @endforeach
                    </div>
                @endif
            </x-slot:templates>

        </x-ui.tabs>

        {{-- ADD DIALOG --}}
        <x-ui.dialog name="add-workout" title="Add workout" description="Pick a template to prefill the exercises.">
            <form method="POST" action="{{ route('workouts.store') }}" class="space-y-4">
                @csrf
                <x-ui.input id="add-name" label="Name (optional)" name="name" :value="old('name')" placeholder="e.g. Push Day" />
                <x-ui.input id="add-date" label="Date" name="date" type="date" :value="old('date', now()->toDateString())" required />
                <x-ui.select label="Template" name="template_id" :options="$templateOptions" value="" />
                <div class="flex justify-end gap-2 pt-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'add-workout')">Cancel</x-ui.button>
                    <x-ui.button type="submit">Add workout</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>

        {{-- EDIT DIALOG --}}
        <x-ui.dialog name="edit-workout" title="Edit workout">
            <form method="POST" x-bind:action="'{{ url('/workouts') }}/' + w.id" class="space-y-4">
                @csrf
                @method('PUT')
                <x-ui.input id="edit-name" label="Name" name="name" x-model="w.name" required />
                <x-ui.input id="edit-date" label="Date" name="date" type="date" x-model="w.date" required />
                <div class="flex justify-end gap-2 pt-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'edit-workout')">Cancel</x-ui.button>
                    <x-ui.button type="submit">Save changes</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>

        {{-- DELETE WORKOUT DIALOG --}}
        <x-ui.dialog name="delete-workout" title="Delete workout?">
            <form method="POST" x-bind:action="'{{ url('/workouts') }}/' + w.id" class="space-y-4">
                @csrf
                @method('DELETE')
                <p class="text-sm text-muted-foreground">
                    <span class="font-medium text-foreground" x-text="w.name"></span>
                    and all of its sets will be permanently deleted.
                </p>
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'delete-workout')">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="destructive">Delete workout</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>

        {{-- DELETE TEMPLATE DIALOG --}}
        <x-ui.dialog name="delete-template" title="Delete template?">
            <form method="POST" x-bind:action="'{{ url('/templates') }}/' + tpl.id" class="space-y-4">
                @csrf
                @method('DELETE')
                <p class="text-sm text-muted-foreground">
                    <span class="font-medium text-foreground" x-text="tpl.name"></span>
                    will be permanently removed from your templates.
                </p>
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'delete-template')">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="destructive">Delete template</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>
    </div>
</x-app-layout>
