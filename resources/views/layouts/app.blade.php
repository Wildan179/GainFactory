@php
    $nav = [
        ['Dashboard', 'dashboard', 'layout-dashboard'],
        ['Schedule', 'schedule', 'calendar'],
        ['Log', 'log', 'circle-plus'],
        ['Progress', 'progress', 'trending-up'],
        ['Coach', 'coach', 'message-square'],
    ];
    $user = auth()->user();
    $initials = collect(explode(' ', $user->name))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="{{ $user->theme ?? 'zinc' }}" data-mode="{{ $user->color_mode ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' · ' : '' }}Gain Factory</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased">

    <aside class="fixed inset-y-0 left-0 hidden w-60 flex-col border-r border-border bg-background lg:flex">
        <a href="{{ route('dashboard') }}" class="flex h-16 items-center px-5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            <x-ui.logo />
        </a>

        <nav class="flex-1 space-y-1 px-3 py-2">
            @foreach ($nav as [$label, $route, $icon])
                <a href="{{ route($route) }}"
                   class="flex h-10 items-center gap-3 rounded-md px-3 text-sm font-medium transition-colors duration-150
                   {{ request()->routeIs($route) ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                    <x-ui.icon :name="$icon" /> {{ $label === 'Coach' ? 'AI Coach' : $label }}
                </a>
            @endforeach
            <a href="{{ route('profile.edit') }}"
               class="flex h-10 items-center gap-3 rounded-md px-3 text-sm font-medium transition-colors duration-150
               {{ request()->routeIs('profile.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                <x-ui.icon name="sliders" /> Settings
            </a>
        </nav>

        <div class="border-t border-border p-3">
            <div class="flex items-center gap-3 px-2 py-1">
                <span class="grid size-9 place-items-center rounded-full bg-muted text-xs font-medium">{{ $initials }}</span>
                <span class="min-w-0 flex-1 truncate text-sm font-medium">{{ $user->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="h-9 w-full rounded-md px-3 text-left text-sm text-muted-foreground transition-colors duration-150 hover:bg-accent hover:text-accent-foreground">
                    Log out
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile header --}}
    <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 border-b border-border bg-background/95 px-4 backdrop-blur-sm lg:hidden">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
            <x-ui.logo variant="icon" size="sm" />
            <h1 class="truncate text-base font-semibold tracking-tight">{{ $title ?? 'Gain Factory' }}</h1>
        </a>
        <div class="flex shrink-0 items-center gap-1">
            <a href="{{ route('profile.edit') }}" class="grid size-10 place-items-center rounded-full bg-muted text-xs font-medium transition-colors duration-150 hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="Settings">{{ $initials }}</a>
        </div>
    </header>

    {{-- Content --}}
    <div class="lg:pl-60">
        <main class="mx-auto w-full max-w-6xl px-4 pb-28 pt-6 lg:px-8 lg:pb-10">
            <div class="mb-6 flex items-center justify-between gap-4">
                <h1 class="hidden text-2xl font-semibold tracking-[-0.02em] lg:block">{{ $title ?? '' }}</h1>
                <div class="flex items-center gap-2">
                    {{ $actions ?? '' }}
                </div>
            </div>

            @if (session('status'))
                <p class="mb-4 rounded-md bg-[var(--success-bg)] px-3 py-2 text-sm text-[var(--success-fg)]">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <p class="mb-4 rounded-md bg-[var(--danger-bg)] px-3 py-2 text-sm text-[var(--danger-fg)]">{{ $errors->first() }}</p>
            @endif

            {{ $slot }}
        </main>
    </div>

    {{-- Mobile bottom tab bar --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-border bg-background pb-[env(safe-area-inset-bottom)] lg:hidden">
        <div class="grid grid-cols-5">
            @foreach ($nav as [$label, $route, $icon])
                <a href="{{ route($route) }}"
                   class="flex h-14 flex-col items-center justify-center gap-1 text-xs transition-colors duration-150
                   {{ request()->routeIs($route) ? 'text-foreground' : 'text-muted-foreground' }}">
                    <x-ui.icon :name="$icon" class="size-5" />
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </nav>
</body>
</html>