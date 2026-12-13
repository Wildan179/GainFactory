@php
    $twelveWeekVolume = array_sum($volumeData);
    $bestStrength = count($strengthData) > 0 ? max($strengthData) : null;
    $latestBody = count($bodyData) > 0 ? end($bodyData) : null;
@endphp

<x-app-layout>
    <x-slot:title>Progress</x-slot:title>

    <div x-data="{ bm: { id: null, label: '' } }" class="space-y-4 lg:space-y-6">
        <x-ui.tabs :tabs="['strength' => 'Strength', 'volume' => 'Volume', 'body' => 'Body']" :default="$tab">

            {{-- STRENGTH --}}
            <x-slot:strength>
                @if ($exercises->isEmpty())
                    <x-ui.card class="text-center">
                        <div class="mx-auto flex max-w-xs flex-col items-center py-8">
                            <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                                <x-ui.icon name="trending-up" class="size-5" />
                            </span>
                            <p class="mt-3 text-sm font-medium">No strength history yet</p>
                            <p class="mt-1 text-[13px] text-muted-foreground">Finish a workout to track your max weight per exercise.</p>
                            <x-ui.button class="mt-4" href="{{ route('log') }}">Start workout</x-ui.button>
                        </div>
                    </x-ui.card>
                @else
                    <x-ui.card>
                        <x-slot:header>
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <div>
                                    <h3 class="text-base font-semibold tracking-tight">Max weight</h3>
                                    <p class="text-[13px] text-muted-foreground">Heaviest completed set per workout</p>
                                </div>
                                @if ($bestStrength !== null)
                                    <span class="font-mono text-sm font-semibold tabular-nums text-foreground">
                                        Best: {{ rtrim(rtrim(number_format($bestStrength, 2), '0'), '.') }} <span class="text-xs font-normal text-muted-foreground">kg</span>
                                    </span>
                                @endif
                            </div>
                        </x-slot:header>

                        <form method="GET" action="{{ route('progress') }}" class="max-w-xs">
                            <input type="hidden" name="tab" value="strength">
                            <x-ui.select name="exercise" :options="$exercises->all()" :value="$selected" :autosubmit="true" />
                        </form>

                        <div class="mt-5">
                            <x-ui.chart type="line" unit="kg" :zero="false" :labels="$strengthLabels"
                                :datasets="[['label' => 'Max weight', 'data' => $strengthData]]" />
                        </div>
                    </x-ui.card>
                @endif
            </x-slot:strength>

            {{-- VOLUME --}}
            <x-slot:volume>
                <x-ui.card>
                    <x-slot:header>
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <div>
                                <h3 class="text-base font-semibold tracking-tight">Weekly volume</h3>
                                <p class="text-[13px] text-muted-foreground">Last 12 weeks, completed sets only</p>
                            </div>
                            <span class="font-mono text-sm font-semibold tabular-nums text-foreground">
                                {{ number_format($twelveWeekVolume, 0) }} <span class="text-xs font-normal text-muted-foreground">kg</span>
                            </span>
                        </div>
                    </x-slot:header>
                    <div class="mt-2">
                        <x-ui.chart type="bar" unit="kg" :labels="$volumeLabels"
                            :datasets="[['label' => 'Volume', 'data' => $volumeData]]" />
                    </div>
                </x-ui.card>
            </x-slot:volume>

            {{-- BODY --}}
            <x-slot:body>
                <div class="grid gap-4 lg:grid-cols-2 lg:gap-6">
                    <x-ui.card>
                        <x-slot:header>
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="text-base font-semibold tracking-tight">Body weight</h3>
                                @if ($latestBody !== null)
                                    <span class="font-mono text-sm font-semibold tabular-nums text-foreground">
                                        {{ rtrim(rtrim(number_format((float) $latestBody, 1), '0'), '.') }} <span class="text-xs font-normal text-muted-foreground">kg</span>
                                    </span>
                                @endif
                            </div>
                        </x-slot:header>
                        <div class="mt-2">
                            @if (count($bodyData) === 0)
                                <div class="flex flex-col items-center py-10 text-center">
                                    <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                                        <x-ui.icon name="scale" class="size-5" />
                                    </span>
                                    <p class="mt-3 text-sm font-medium">No weight entries yet</p>
                                    <p class="mt-1 text-[13px] text-muted-foreground">Add your first check-in to plot your trend.</p>
                                </div>
                            @else
                                <x-ui.chart type="line" unit="kg" :zero="false" :labels="$bodyLabels"
                                    :datasets="[['label' => 'Weight', 'data' => $bodyData]]" />
                            @endif
                        </div>
                    </x-ui.card>

                    <x-ui.card>
                        <x-slot:header>
                            <h3 class="text-base font-semibold tracking-tight">Add entry</h3>
                            <p class="text-[13px] text-muted-foreground">Log your body weight check-in.</p>
                        </x-slot:header>
                        <form method="POST" action="{{ route('body-metrics.store') }}" class="space-y-4">
                            @csrf
                            <x-ui.input id="bm-date" label="Date" name="date" type="date" :value="old('date', now()->toDateString())" required />
                            <x-ui.input id="bm-weight" label="Weight (kg)" name="weight_kg" type="number" step="0.1" inputmode="decimal" placeholder="e.g. 74.5" :value="old('weight_kg')" required />
                            <x-ui.input id="bm-notes" label="Notes (optional)" name="notes" placeholder="Morning fasted, post-workout..." :value="old('notes')" />
                            <x-ui.button type="submit" class="w-full">Save entry</x-ui.button>
                        </form>
                    </x-ui.card>
                </div>

                @if ($bodyRecent->isNotEmpty())
                    <x-ui.card padding="none" class="mt-4 lg:mt-6">
                        <div class="border-b border-border px-5 py-3.5 lg:px-6">
                            <h3 class="text-sm font-semibold tracking-tight">Recent entries</h3>
                        </div>
                        <div class="divide-y divide-border px-5 lg:px-6">
                            @foreach ($bodyRecent as $m)
                                @php $weightFormatted = rtrim(rtrim(number_format($m->weight_kg, 1), '0'), '.').' kg'; @endphp
                                <div class="flex items-center gap-3 py-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-mono text-sm font-semibold tabular-nums">{{ $weightFormatted }}</p>
                                        <p class="truncate text-[13px] text-muted-foreground">
                                            {{ $m->date->format('D, d M Y') }}@if ($m->notes) · {{ $m->notes }}@endif
                                        </p>
                                    </div>
                                    <button type="button"
                                        @click="bm = @js(['id' => $m->id, 'label' => $weightFormatted.' on '.$m->date->format('d M Y')]); $dispatch('open-dialog', 'delete-metric')"
                                        aria-label="Delete entry"
                                        class="grid size-11 shrink-0 cursor-pointer place-items-center rounded-md text-muted-foreground transition-colors duration-150 hover:bg-accent hover:text-destructive focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                        <x-ui.icon name="trash-2" class="size-4" />
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </x-ui.card>
                @endif
            </x-slot:body>
        </x-ui.tabs>

        {{-- PERSONAL RECORDS --}}
        <x-ui.card>
            <x-slot:header>
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-base font-semibold tracking-tight">Personal records</h3>
                        <p class="text-[13px] text-muted-foreground">Heaviest completed set per exercise</p>
                    </div>
                    @if ($records->isNotEmpty())
                        <span class="font-mono text-xs tabular-nums text-muted-foreground">{{ $records->count() }}</span>
                    @endif
                </div>
            </x-slot:header>

            @if ($records->isEmpty())
                <div class="flex flex-col items-center py-6 text-center">
                    <span class="grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
                        <x-ui.icon name="trophy" class="size-5" />
                    </span>
                    <p class="mt-3 text-sm font-medium">No personal records yet</p>
                    <p class="mt-1 text-[13px] text-muted-foreground">Complete weighted sets in a finished workout to set your first PR.</p>
                </div>
            @else
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-border text-left text-[11px] font-medium uppercase tracking-wider text-muted-foreground">
                                <th class="py-2.5 pr-4">Exercise</th>
                                <th class="py-2.5 pr-4">Best set</th>
                                <th class="py-2.5 text-right">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($records as $r)
                                <tr class="transition-colors duration-150 hover:bg-muted/40">
                                    <td class="py-3 pr-4 font-medium">{{ $r['name'] }}</td>
                                    <td class="py-3 pr-4 font-mono tabular-nums">
                                        {{ rtrim(rtrim(number_format($r['weight'], 2), '0'), '.') }} kg × {{ $r['reps'] }}
                                    </td>
                                    <td class="py-3 text-right text-xs tabular-nums text-muted-foreground">{{ $r['date']->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-ui.card>

        {{-- DELETE BODY METRIC DIALOG --}}
        <x-ui.dialog name="delete-metric" title="Delete entry?">
            <form method="POST" x-bind:action="'{{ url('/body-metrics') }}/' + bm.id" class="space-y-4">
                @csrf
                @method('DELETE')
                <p class="text-sm text-muted-foreground">
                    Remove <span class="font-medium text-foreground" x-text="bm.label"></span> from your body metrics?
                </p>
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close-dialog', 'delete-metric')">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="destructive">Delete entry</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>
    </div>
</x-app-layout>
