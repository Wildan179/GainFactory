<x-app-layout>
    <x-slot:title>Progress</x-slot:title>

    <div class="space-y-4 lg:space-y-6">
        <x-ui.tabs :tabs="['strength' => 'Strength', 'volume' => 'Volume', 'body' => 'Body']" :default="$tab">

            {{-- STRENGTH --}}
            <x-slot:strength>
                @if ($exercises->isEmpty())
                    <x-ui.card class="text-center">
                        <p class="text-sm text-muted-foreground">Finish a workout to see your strength progress.</p>
                    </x-ui.card>
                @else
                    <x-ui.card>
                        <x-slot:header>
                            <h3 class="text-base font-semibold">Max weight</h3>
                            <p class="text-[13px] text-muted-foreground">Heaviest completed set per workout</p>
                        </x-slot:header>

                        <form method="GET" action="{{ route('progress') }}" class="mt-4 max-w-xs">
                            <input type="hidden" name="tab" value="strength">
                            <select name="exercise" onchange="this.form.submit()" aria-label="Exercise"
                                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                @foreach ($exercises as $id => $name)
                                    <option value="{{ $id }}" @selected($id === $selected)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </form>

                        <div class="mt-4">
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
                        <h3 class="text-base font-semibold">Weekly volume</h3>
                        <p class="text-[13px] text-muted-foreground">Last 12 weeks, completed sets only</p>
                    </x-slot:header>
                    <div class="mt-4">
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
                            <h3 class="text-base font-semibold">Body weight</h3>
                        </x-slot:header>
                        <div class="mt-4">
                            @if (count($bodyData) === 0)
                                <p class="py-10 text-center text-sm text-muted-foreground">No entries yet. Add your first weight.</p>
                            @else
                                <x-ui.chart type="line" unit="kg" :zero="false" :labels="$bodyLabels"
                                    :datasets="[['label' => 'Weight', 'data' => $bodyData]]" />
                            @endif
                        </div>
                    </x-ui.card>

                    <x-ui.card>
                        <x-slot:header>
                            <h3 class="text-base font-semibold">Add entry</h3>
                        </x-slot:header>
                        <form method="POST" action="{{ route('body-metrics.store') }}" class="mt-4 space-y-4">
                            @csrf
                            <x-ui.input id="bm-date" label="Date" name="date" type="date" :value="old('date', now()->toDateString())" required />
                            <x-ui.input id="bm-weight" label="Weight (kg)" name="weight_kg" type="number" step="0.1" inputmode="decimal" :value="old('weight_kg')" required />
                            <x-ui.input id="bm-notes" label="Notes (optional)" name="notes" :value="old('notes')" />
                            <x-ui.button type="submit" class="w-full">Save</x-ui.button>
                        </form>
                    </x-ui.card>
                </div>

                @if ($bodyRecent->isNotEmpty())
                    <x-ui.card class="mt-4 !p-0 lg:mt-6">
                        <div class="divide-y divide-border px-4 lg:px-5">
                            @foreach ($bodyRecent as $m)
                                <div class="flex items-center gap-3 py-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium tabular-nums">{{ rtrim(rtrim(number_format($m->weight_kg, 1), '0'), '.') }} kg</p>
                                        <p class="truncate text-[13px] text-muted-foreground">
                                            {{ $m->date->format('D, d M Y') }}@if ($m->notes) · {{ $m->notes }}@endif
                                        </p>
                                    </div>
                                    <form method="POST" action="{{ route('body-metrics.destroy', $m) }}"
                                          @submit="if (! confirm('Delete this entry?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Delete entry"
                                            class="grid size-10 place-items-center rounded-md text-muted-foreground hover:bg-accent hover:text-destructive">
                                            <x-ui.icon name="x" class="size-4" />
                                        </button>
                                    </form>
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
                <h3 class="text-base font-semibold">Personal records</h3>
            </x-slot:header>

            @if ($records->isEmpty())
                <p class="mt-4 text-sm text-muted-foreground">No records yet.</p>
            @else
                <div class="mt-4 w-full overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-border text-left text-xs text-muted-foreground">
                                <th class="py-2 pr-4 font-normal">Exercise</th>
                                <th class="py-2 pr-4 font-normal">Best set</th>
                                <th class="py-2 font-normal">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $r)
                                <tr class="border-b border-border last:border-0">
                                    <td class="py-3 pr-4">{{ $r['name'] }}</td>
                                    <td class="py-3 pr-4 font-mono tabular-nums">{{ rtrim(rtrim(number_format($r['weight'], 2), '0'), '.') }} kg × {{ $r['reps'] }}</td>
                                    <td class="py-3 text-muted-foreground">{{ $r['date']->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
