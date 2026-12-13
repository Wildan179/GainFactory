@props(['type' => 'bar', 'labels' => [], 'datasets' => [], 'height' => 'h-64', 'unit' => '', 'zero' => true])
<div class="relative {{ $height }}"
     x-data="{
        ready: false,
        css(v) { return getComputedStyle(document.documentElement).getPropertyValue(v).trim() },
        render() {
            const canvas = this.$refs.canvas;
            if (!canvas || !window.Chart) return;
            if (canvas._chart) canvas._chart.destroy();

            const type = @js($type);
            const unit = @js($unit);
            const grid = this.css('--border');
            const text = this.css('--muted-foreground');
            const fg = this.css('--foreground');
            const card = this.css('--card');
            const bg = this.css('--background');
            const colors = ['--chart-1', '--chart-2', '--chart-3', '--chart-4'];
            const rawDatasets = @js($datasets);

            const datasets = rawDatasets.map((d, i) => {
                const color = this.css(colors[i % 4]);
                return {
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 36,
                    borderWidth: type === 'line' ? 2 : 0,
                    tension: 0.3,
                    pointRadius: type === 'line' ? 3.5 : 0,
                    pointHoverRadius: type === 'line' ? 5.5 : 0,
                    pointBackgroundColor: bg,
                    pointBorderColor: color,
                    pointBorderWidth: 2,
                    ...d,
                    backgroundColor: color,
                    borderColor: color,
                };
            });

            const font = { family: `'Geist Variable', system-ui, sans-serif`, size: 11 };

            canvas._chart = new window.Chart(canvas, {
                type,
                data: { labels: @js($labels), datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 150 },
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            display: datasets.length > 1,
                            labels: { color: text, boxWidth: 10, boxHeight: 10, usePointStyle: true, font },
                        },
                        tooltip: {
                            backgroundColor: card,
                            titleColor: fg,
                            bodyColor: fg,
                            borderColor: grid,
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 10,
                            displayColors: datasets.length > 1,
                            titleFont: { ...font, weight: '600' },
                            bodyFont: { ...font, family: `'Geist Mono Variable', ui-monospace, monospace` },
                            callbacks: {
                                label: (c) => {
                                    const prefix = datasets.length > 1 && c.dataset.label ? c.dataset.label + ': ' : '';
                                    return prefix + Number(c.parsed.y).toLocaleString() + (unit ? ' ' + unit : '');
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: text, font, maxRotation: 0, autoSkipPadding: 12 },
                            border: { color: grid },
                        },
                        y: {
                            beginAtZero: @js($zero),
                            grid: { color: grid, tickLength: 0 },
                            border: { display: false },
                            ticks: {
                                color: text,
                                font: { ...font, family: `'Geist Mono Variable', ui-monospace, monospace` },
                                maxTicksLimit: 5,
                                padding: 8,
                                callback: (v) => Number(v).toLocaleString() + (unit ? ' ' + unit : ''),
                            },
                        },
                    },
                },
            });
            this.ready = true;
        },
     }"
     x-init="$nextTick(() => render())"
     x-on:theme-changed.window="$nextTick(() => render())">
    <div x-show="!ready" class="absolute inset-0 rounded-md bg-muted animate-pulse"></div>
    <canvas x-ref="canvas" class="transition-opacity duration-150" :class="ready ? 'opacity-100' : 'opacity-0'"></canvas>
</div>
