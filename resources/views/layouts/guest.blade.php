<!DOCTYPE html>
<html lang="en" data-theme="zinc" data-mode="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script>
        document.documentElement.dataset.mode =
            window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-8">
        <a href="/" class="mb-6 flex items-center gap-3">
            <x-ui.logo />
            <span class="font-semibold tracking-tight">{{ config('app.name') }}</span>
        </a>

        <div class="w-full max-w-[400px] rounded-lg border border-border bg-card p-6">
            {{ $slot }}
        </div>
    </div>
</body>
</html>