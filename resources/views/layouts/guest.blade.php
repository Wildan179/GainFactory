@props(['title' => null])
<!DOCTYPE html>
<html lang="en" data-theme="zinc" data-mode="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}Gain Factory</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <script>
        document.documentElement.dataset.mode =
            window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-8">
        <a href="/" class="mb-6 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            <x-ui.logo size="lg" />
        </a>

        <div class="w-full max-w-[400px] rounded-lg border border-border bg-card p-6 text-card-foreground">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
