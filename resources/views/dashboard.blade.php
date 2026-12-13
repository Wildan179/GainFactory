<x-app-layout>
    <x-slot:title>{{ $greeting }}</x-slot:title>

    <x-slot:actions>
        <x-ui.button href="{{ route('log') }}">Start workout</x-ui.button>
    </x-slot:actions>

    <div class="space-y-4 lg:space-y-6">

        {{-- Stat cards --}}
        <div class="grid gap-4 sm:grid-cols-3 lg:gap-6">
            <x-ui.stat-card label="Workouts this week" :value="$workoutsThisWeek" />
            <x-ui.stat-card label="Current streak" :value="$streak" unit="days" />
            <x-ui.stat-card label="Total volume" :value="number_format($totalVolume, 0)" unit="kg" />
        </div>

        {{-- Weekly strip --}}
        <x-ui.card>
            <div class="grid grid-cols-7 gap-1 text-center">
                @for ($i = 0; $i < 7; $i++)
                    @php
                        $day = $weekStart->copy()->addDays($i);
                        $items = $weekWorkouts->get($day->toDateString(), collect());
                        $cls = 'flex flex-col items-center gap-1 rounded-md py-2 '
                            . ($day->isToday() ? 'bg-accent font-semibold' : '');
                    @endphp
                    @if ($items->isNotEmpty())
                        <a href="{{ route('workouts.show', $items->first()) }}" class="{{ $cls }} hover:bg-accent">
                    @else
                        <div class="{{ $cls }}">
                    @endif
                        <span class="text-xs text-muted-foreground">{{ $day->format('D') }}</span>
                        <span class="text-sm tabular-nums">{{ $day->day }}</span>
                        <span class="flex h-1.5 gap-0.5">
                            @foreach ($items->take(3) as $it)
                                <span class="size-1.5 rounded-full {{ $it->status === 'done' ? 'bg-primary' : 'bg-muted-foreground' }}"></span>
                            @endforeach
                        </span>
                    @if ($items->isNotEmpty())
                        </a>
                    @else
                        </div>
                    @endif
                @endfor
            </div>
        </x-ui.card>

        <div class="grid gap-4 lg:grid-cols-2 lg:gap-6">

            {{-- Today's checklist --}}
            <x-ui.card>
                <x-slot:header>
                    <h3 class="text-base font-semibold">Today's checklist</h3>
                </x-slot:header>

                @forelse ($todayWorkouts as $w)
                    <div class="{{ $loop->first ? '' : 'mt-5' }}">
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <a href="{{ route('workouts.show', $w) }}" class="truncate text-sm font-medium hover:underline">{{ $w->name }}</a>
                            <x-ui.badge :variant="$w->status === 'done' ? 'done' : 'pending'">{{ $w->status }}</x-ui.badge>
                        </div>

                        @forelse ($w->workoutExercises as $we)
                            @php $done = $we->sets->isNotEmpty() && $we->sets->every(fn ($s) => $s->is_done); @endphp
                            <a href="{{ route('workouts.show', $w) }}"
                               class="flex min-h-11 items-center gap-3 border-t border-border py-2 first:border-0">
                                <span class="grid size-5 shrink-0 place-items-center rounded-[4px] border {{ $done ? 'border-primary bg-primary' : 'border-input' }}">
                                    @if ($done)<x-ui.icon name="check" class="size-3.5 text-primary-foreground" />@endif
                                </span>
                                <span class="min-w-0 flex-1 truncate text-sm {{ $done ? 'text-muted-foreground line-through' : '' }}">{{ $we->exercise->name }}</span>
                                <span class="text-xs tabular-nums text-muted-foreground">{{ $we->sets->where('is_done', true)->count() }}/{{ $we->sets->count() }}</span>
                            </a>
                        @empty
                            <p class="text-[13px] text-muted-foreground">No exercises in this workout.</p>
                        @endforelse
                    </div>
                @empty
                    <div class="py-6 text-center">
                        <p class="text-sm text-muted-foreground">Nothing scheduled for today.</p>
                        <x-ui.button class="mt-4" href="{{ route('schedule') }}">Add workout</x-ui.button>
                    </div>
                @endforelse
            </x-ui.card>

            {{-- Volume chart --}}
            <x-ui.card>
                <x-slot:header>
                    <h3 class="text-base font-semibold">Volume</h3>
                    <p class="text-[13px] text-muted-foreground">Last 7 days</p>
                </x-slot:header>
                <div class="mt-4">
                    <x-ui.chart type="bar" unit="kg" :labels="$chartLabels"
                        :datasets="[['label' => 'Volume', 'data' => $chartData]]" />
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>