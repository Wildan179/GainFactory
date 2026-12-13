@props(['type' => 'bar', 'labels' => [], 'datasets' => [], 'height' => 'h-64', 'unit' => '', 'zero' => true])
<div class="{{ $height }}"
     x-data="{
        css(v) { return getComputedStyle(document.documentElement).getPropertyValue(v).trim() },
        render() {
            const canvas = this.$refs.canvas;
            if (canvas._chart) canvas._chart.destroy();
            const type = '{{ $type }}';
            const unit = @js($unit);
            const colors = ['--chart-1', '--chart-2', '--chart-3', '--chart-4'];
            const datasets = @js($datasets).map((d, i) => ({
                borderRadius: 4,
                borderWidth: type === 'line' ? 2 : 0,
                tension: 0.3,
                pointRadius: 3,
                ...d,
                backgroundColor: this.css(colors[i % 4]),
                borderColor: this.css(colors[i % 4]),
            }));
            const grid = this.css('--border');
            const text = this.css('--muted-foreground');
            canvas._chart = new window.Chart(canvas, {
                type,
                data: { labels: @js($labels), datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: datasets.length > 1, labels: { color: text, boxWidth: 10 } },
                        tooltip: {
                            backgroundColor: this.css('--card'),
                            titleColor: this.css('--foreground'),
                            bodyColor: this.css('--foreground'),
                            borderColor: grid, borderWidth: 1, padding: 10,
                            callbacks: { label: (c) => c.parsed.y.toLocaleString() + (unit ? ' ' + unit : '') },
                        },
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: text }, border: { color: grid } },
                        y: { grid: { color: grid }, ticks: { color: text }, border: { display: false }, beginAtZero: @js($zero) },
                    },
                },
            });
        },
     }"
     x-init="render()"
     x-on:theme-changed.window="render()">
    <canvas x-ref="canvas"></canvas>
</div>