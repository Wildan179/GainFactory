@php
    $todayTotalSets = $todayWorkouts->sum(fn ($w) => $w->workoutExercises->sum(fn ($we) => $we->sets->count()));
    $todayDoneSets = $todayWorkouts->sum(fn ($w) => $w->workoutExercises->sum(fn ($we) => $we->sets->where('is_done', true)->count()));
    $todayPct = $todayTotalSets > 0 ? (int) round(($todayDoneSets / $todayTotalSets) * 100) : 0;
    $weekVolumeTotal = array_sum($chartData);
@endphp

<x-app-layout>
    <x-slot:title>{{ $greeting }}</x-slot:title>

    <x-slot:actions>
        <x-ui.button href="{{ route('log') }}" class="w-full sm:w-auto">
            <x-ui.icon name="circle-plus" class="size-4" /> Start workout
        </x-ui.button>
    </x-slot:actions>

    <div class="space-y-4 lg:space-y-6">

        {{-- Stat cards --}}
        <div class="grid gap-4 sm:grid-cols-3 lg:gap-6">
            <x-ui.stat-card label="Workouts this week" :value="$workoutsThisWeek" icon="dumbbell" />
            <x-ui.stat-card label="Current streak" :value="$streak" unit="days" icon="flame" />
            <x-ui.stat-card label="Total volume" :value="number_format($totalVolume, 0)" unit="kg" icon="bar-chart-2" />
        </div>

        {{-- Weekly strip --}}
        <x-ui.card>
            <div class="mb-3 flex items-center justify-between gap-2">
                <h2 class="text-sm font-semibold tracking-tight">This week</h2>
                <a href="{{ route('schedule') }}" class="inline-flex items-center gap-1 text-xs font-medium text-muted-foreground transition-colors duration-150 hover:text-foreground">
                    Schedule <x-ui.icon name="arrow-right" class="size-3.5" />
                </a>
            </div>
            <div class="grid grid-cols-7 gap-1 text-center sm:gap-2">
                @for ($i = 0; $i < 7; $i++)
                    @php
                        $day = $weekStart->copy()->addDays($i);
                        $items = $weekWorkouts->get($day->toDateString(), collect());
                        $isToday = $day->isToday();
                        $cls = 'flex min-h-16 flex-col items-center justify-center gap-1 rounded-md border px-1 py-2 transition-colors duration-150 '
                            . ($isToday ? 'border-primary/40 bg-accent text-foreground' : 'border-transparent text-foreground');
                    @endphp
                    @if ($items->isNotEmpty())
                        <a href="{{ route('workouts.show', $items->first()) }}" class="{{ $cls }} hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    @else
                        <div class="{{ $cls }}">
                    @endif
                        <span class="text-[11px] font-medium text-muted-foreground">{{ $day->format('D') }}</span>
                        <span class="text-sm font-semibold tabular-nums">{{ $day->day }}</span>
                        <span class="flex h-1.5 items-center gap-1">
                            @foreach ($items->take(3) as $it)
                                <span class="size-1.5 rounded-full {{ $it->status === 'done' ? 'bg-primary' : 'bg-muted-foreground/60' }}"></span>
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
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-semibold tracking-tight">Today's checklist</h3>
                        @if ($todayTotalSets > 0)
                            <span class="font-mono text-xs tabular-nums text-muted-foreground">{{ $todayDoneSets }}/{{ $todayTotalSets }} sets</span>
                        @endif
                    </div>
                    @if ($todayTotalSets > 0)
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-muted">
                            <div class="h-full rounded-full bg-primary transition-all duration-150" style="width: {{ $todayPct }}%"></div>
                        </div>
                    @endif
                </x-slot:header>

                @forelse ($todayWorkouts as $w)
                    <div class="{{ $loop->first ? '' : 'mt-5 border-t border-border pt-4' }}">
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <a href="{{ route('workouts.show', $w) }}" class="truncate text-sm font-semibold transition-colors duration-150 hover:underline">
                                {{ $w->name }}
                            </a>
                            <x-ui.badge :variant="$w->status === 'done' ? 'done' : 'pending'">{{ $w->status }}</x-ui.badge>
                        </div>

                        @forelse ($w->workoutExercises as $we)
                            @php
                                $doneCount = $we->sets->where('is_done', true)->count();
                                $totalCount = $we->sets->count();
                                $done = $totalCount > 0 && $doneCount === $totalCount;
                            @endphp
                            <a href="{{ route('workouts.show', $w) }}"
                               class="flex min-h-11 items-center gap-3 rounded-md border-t border-border px-1 py-2 transition-colors duration-150 first:border-0 hover:bg-accent/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                <span class="grid size-5 shrink-0 place-items-center rounded-[4px] border transition-colors duration-150 {{ $done ? 'border-primary bg-primary' : 'border-input bg-background' }}">
                                    @if ($done)<x-ui.icon name="check" class="size-3.5 text-primary-foreground" />@endif
                                </span>
                                <span class="min-w-0 flex-1 truncate text-sm {{ $done ? 'text-muted-foreground line-through' : '' }}">{{ $we->exercise->name }}</span>
                                <span class="font-mono text-xs tabular-nums text-muted-foreground">{{ $doneCount }}/{{ $totalCount }}</span>
                            </a>
                        @empty
                            <p class="py-2 text-[13px] text-muted-foreground">No exercises in this workout.</p>
                        @endforelse
                    </div>
                @empty
                    <div class="flex flex-col items-center py-8 text-center">
                        <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                            <x-ui.icon name="calendar" class="size-5" />
                        </span>
                        <p class="mt-3 text-sm font-medium">Nothing scheduled for today</p>
                        <p class="mt-1 text-[13px] text-muted-foreground">Plan a session in your schedule to get started.</p>
                        <x-ui.button class="mt-4" href="{{ route('schedule') }}">Add workout</x-ui.button>
                    </div>
                @endforelse
            </x-ui.card>

            {{-- Volume chart --}}
            <x-ui.card>
                <x-slot:header>
                    <div class="flex items-baseline justify-between gap-2">
                        <div>
                            <h3 class="text-base font-semibold tracking-tight">Volume</h3>
                            <p class="text-[13px] text-muted-foreground">Last 7 days</p>
                        </div>
                        <span class="font-mono text-sm font-semibold tabular-nums text-foreground">
                            {{ number_format($weekVolumeTotal, 0) }} <span class="text-xs font-normal text-muted-foreground">kg</span>
                        </span>
                    </div>
                </x-slot:header>
                <div class="mt-2">
                    <x-ui.chart type="bar" unit="kg" :labels="$chartLabels"
                        :datasets="[['label' => 'Volume', 'data' => $chartData]]" />
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
