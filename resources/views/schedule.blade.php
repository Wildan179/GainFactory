<x-app-layout>
    <x-slot:title>Schedule</x-slot:title>

    <x-slot:actions>
        <x-ui.button x-data x-on:click="$dispatch('open-dialog', 'add-workout')">
            <x-ui.icon name="plus" class="size-4" /> Add workout
        </x-ui.button>
    </x-slot:actions>

    <div x-data="{ w: { id: null, name: '', date: '' } }">


        <x-ui.tabs :tabs="['list' => 'List', 'calendar' => 'Calendar', 'templates' => 'Templates']" :default="request()->has('month') ? 'calendar' : 'list'">   

            {{-- LIST --}}
            <x-slot:list>
                @if ($upcoming->isEmpty() && $past->isEmpty())
                    <x-ui.card class="text-center">
                        <p class="text-sm text-muted-foreground">No workouts yet.</p>
                        <x-ui.button class="mt-4" x-data x-on:click="$dispatch('open-dialog', 'add-workout')">Add workout</x-ui.button>
                    </x-ui.card>
                @else
                    <div class="space-y-6">
                        @foreach (['Upcoming' => $upcoming, 'Past' => $past] as $heading => $group)
                            @if ($group->isNotEmpty())
                                <section>
                                    <h2 class="mb-2 text-sm font-semibold text-muted-foreground">{{ $heading }}</h2>
                                    <x-ui.card class="!p-0">
                                        <div class="divide-y divide-border px-4 lg:px-5">
                                            @foreach ($group as $w)
                                                <div class="flex items-center gap-3 py-3">
                                                    <a href="{{ route('workouts.show', $w) }}" class="min-w-0 flex-1">
                                                        <p class="truncate text-sm font-medium">{{ $w->name }}</p>
                                                        <p class="text-[13px] text-muted-foreground">
                                                            {{ $w->date->format('D, d M Y') }} · {{ $w->workout_exercises_count }} {{ Str::plural('exercise', $w->workout_exercises_count) }}
                                                        </p>
                                                    </a>

                                                    <x-ui.badge :variant="$w->status === 'done' ? 'done' : 'pending'">{{ $w->status }}</x-ui.badge>

                                                    <div x-data="{ menu: false }" class="relative"
                                                         @click.outside="menu = false" @keydown.escape="menu = false">
                                                        <button type="button" @click="menu = !menu" aria-label="Actions"
                                                            class="grid size-10 place-items-center rounded-md text-muted-foreground hover:bg-accent hover:text-accent-foreground">
                                                            <x-ui.icon name="more" class="size-4" />
                                                        </button>
                                                        <div x-show="menu" x-cloak
                                                             class="absolute right-0 z-20 mt-1 w-32 rounded-md border border-border bg-background p-1">
                                                            <button type="button"
                                                                @click="w = @js(['id' => $w->id, 'name' => $w->name, 'date' => $w->date->toDateString()]); menu = false; $dispatch('open-dialog', 'edit-workout')"
                                                                class="flex h-9 w-full items-center rounded-sm px-2 text-sm hover:bg-accent">Edit</button>
                                                            <button type="button"
                                                                @click="w = @js(['id' => $w->id, 'name' => $w->name, 'date' => $w->date->toDateString()]); menu = false; $dispatch('open-dialog', 'delete-workout')"
                                                                class="flex h-9 w-full items-center rounded-sm px-2 text-sm text-destructive hover:bg-accent">Delete</button>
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
                    <div class="mb-4 flex items-center justify-between">
                        <a href="{{ route('schedule', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}"
                           class="grid size-10 place-items-center rounded-md hover:bg-accent" aria-label="Previous month">‹</a>
                        <h3 class="text-base font-semibold">{{ $month->format('F Y') }}</h3>
                        <a href="{{ route('schedule', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}"
                           class="grid size-10 place-items-center rounded-md hover:bg-accent" aria-label="Next month">›</a>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-xs text-muted-foreground">
                        @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dow)
                            <div class="py-1">{{ $dow }}</div>
                        @endforeach
                    </div>

                    <div class="mt-1 grid grid-cols-7 gap-1">
                        @for ($d = $gridStart->copy(); $d->lte($gridEnd); $d->addDay())
                            @php
                                $items = $byDate->get($d->toDateString(), collect());
                                $cls = 'flex h-12 flex-col items-center justify-center gap-1 rounded-md text-sm '
                                    . ($d->month === $month->month ? '' : 'text-muted-foreground/50 ')
                                    . ($d->isToday() ? 'bg-accent font-semibold' : '');
                            @endphp
                            @if ($items->isNotEmpty())
                                <a href="{{ route('workouts.show', $items->first()) }}" class="{{ $cls }} hover:bg-accent">
                                    <span>{{ $d->day }}</span>
                                    <span class="flex gap-0.5">
                                        @foreach ($items->take(3) as $it)
                                            <span class="size-1.5 rounded-full {{ $it->status === 'done' ? 'bg-primary' : 'bg-muted-foreground' }}"></span>
                                        @endforeach
                                    </span>
                                </a>
                            @else
                                <div class="{{ $cls }}"><span>{{ $d->day }}</span></div>
                            @endif
                        @endfor
                    </div>
                </x-ui.card>
            </x-slot:calendar>

{{-- TEMPLATES --}}
<x-slot:templates>
    <div class="grid gap-4 sm:grid-cols-2 lg:gap-6">
        @foreach ($templateList as $t)
            <x-ui.card>
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h3 class="truncate text-base font-semibold">{{ $t->name }}</h3>
                        <p class="text-[13px] text-muted-foreground">
                            {{ $t->templateExercises->count() }} exercises · {{ $t->user_id ? 'Yours' : 'Built-in' }}
                        </p>
                    </div>
                    @if ($t->user_id === auth()->id())
                        <form method="POST" action="{{ route('templates.destroy', $t) }}"
                              @submit="if (! confirm('Delete template {{ addslashes($t->name) }}?')) $event.preventDefault()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Delete template"
                                class="grid size-10 place-items-center rounded-md text-muted-foreground hover:bg-accent hover:text-destructive">
                                <x-ui.icon name="x" class="size-4" />
                            </button>
                        </form>
                    @endif
                </div>
                <ul class="mt-3 space-y-1 text-sm text-muted-foreground">
                    @foreach ($t->templateExercises as $te)
                        <li>{{ $te->exercise->name }}</li>
                    @endforeach
                </ul>
            </x-ui.card>
        @endforeach
    </div>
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
                    <x-ui.button type="submit">Save</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>

        {{-- DELETE DIALOG --}}
        <x-ui.dialog name="delete-workout" title="Delete workout?">
            <form method="POST" x-bind:action="'{{ url('/workouts') }}/' + w.id" class="space-y-4">
                @csrf
                @method('DELETE')
                <p class="text-sm text-muted-foreground">
                    <span class="font-medium text-foreground" x-text="w.name"></span>
                    and all its sets will be permanently deleted.
                </p>
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'delete-workout')">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="destructive">Delete</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>
    </div>
</x-app-layout>