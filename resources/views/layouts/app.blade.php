@php
    $nav = [
        ['Dashboard', 'dashboard', 'layout-dashboard'],
        ['Schedule', 'schedule', 'calendar'],
        ['Log', 'log', 'circle-plus'],
        ['Progress', 'progress', 'trending-up'],
        ['Coach', 'coach', 'message-square'],
    ];
    $user = auth()->user();
    $initials = collect(explode(' ', $user->name))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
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

    {{-- Desktop sidebar --}}
    <aside class="fixed inset-y-0 left-0 hidden w-60 flex-col border-r border-border bg-background lg:flex">
        <a href="{{ route('dashboard') }}" class="flex h-16 items-center px-5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            <x-ui.logo />
        </a>

        <nav class="flex-1 space-y-1 px-3 py-2" aria-label="Primary">
            @foreach ($nav as [$label, $route, $icon])
                @php
                    $isActive = request()->routeIs($route) || ($route === 'log' && request()->routeIs('workouts.show'));
                @endphp
                <a href="{{ route($route) }}"
                   class="flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring
                   {{ $isActive ? 'bg-accent text-foreground' : 'text-muted-foreground hover:bg-accent/60 hover:text-foreground' }}">
                    <x-ui.icon :name="$icon" class="size-4 {{ $isActive ? 'text-primary' : '' }}" />
                    <span>{{ $label === 'Coach' ? 'AI Coach' : $label }}</span>
                </a>
            @endforeach
            <a href="{{ route('profile.edit') }}"
               class="flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring
               {{ request()->routeIs('profile.*') ? 'bg-accent text-foreground' : 'text-muted-foreground hover:bg-accent/60 hover:text-foreground' }}">
                <x-ui.icon name="sliders" class="size-4 {{ request()->routeIs('profile.*') ? 'text-primary' : '' }}" />
                <span>Settings</span>
            </a>
        </nav>

        <div class="border-t border-border p-3">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-md px-2 py-2 transition-colors duration-150 hover:bg-accent/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-muted text-xs font-semibold tracking-tight">{{ $initials }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">{{ $user->name }}</p>
                    <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="flex min-h-10 w-full cursor-pointer items-center gap-2.5 rounded-md px-2.5 text-left text-sm text-muted-foreground transition-colors duration-150 hover:bg-accent/60 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    <x-ui.icon name="log-out" class="size-4" />
                    <span>Log out</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile header --}}
    <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 border-b border-border bg-background/95 px-4 backdrop-blur-sm lg:hidden">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            <x-ui.logo variant="icon" size="sm" />
            <h1 class="truncate text-base font-semibold tracking-tight">{{ $title ?? 'Gain Factory' }}</h1>
        </a>
        <div class="flex shrink-0 items-center gap-1">
            <a href="{{ route('profile.edit') }}" class="grid size-11 place-items-center rounded-full bg-muted text-xs font-semibold tracking-tight transition-colors duration-150 hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="Settings">{{ $initials }}</a>
        </div>
    </header>

    {{-- Content --}}
    <div class="min-w-0 lg:pl-60">
        <main class="mx-auto w-full max-w-6xl px-4 pb-[calc(6.5rem+env(safe-area-inset-bottom))] pt-5 lg:px-8 lg:pb-12 lg:pt-8">
            @if (isset($title) || isset($actions))
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 lg:mb-6">
                    <h1 class="hidden text-2xl font-semibold tracking-[-0.02em] lg:block">{{ $title ?? '' }}</h1>
                    @isset($actions)
                        <div class="flex w-full items-center justify-end gap-2 lg:w-auto">
                            {{ $actions }}
                        </div>
                    @endisset
                </div>
            @endif

            @php
                $flashMap = [
                    'profile-updated' => 'Profile details saved.',
                    'password-updated' => 'Password updated.',
                    'verification-link-sent' => 'Verification link sent.',
                ];
                $statusText = session('status') ? ($flashMap[session('status')] ?? session('status')) : null;
            @endphp
            @if ($statusText)
                <div x-data="{ show: true }" x-show="show"
                     class="mb-4 flex items-center justify-between gap-3 rounded-lg border border-border bg-[var(--success-bg)] px-3.5 py-2.5 text-sm text-[var(--success-fg)]">
                    <div class="flex min-w-0 items-center gap-2">
                        <x-ui.icon name="check-circle-2" class="size-4 shrink-0" />
                        <span class="truncate">{{ $statusText }}</span>
                    </div>
                    <button type="button" @click="show = false" aria-label="Dismiss"
                        class="grid size-7 shrink-0 place-items-center rounded-md opacity-70 transition-opacity duration-150 hover:opacity-100">
                        <x-ui.icon name="x" class="size-3.5" />
                    </button>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 flex items-center gap-2 rounded-lg border border-destructive/30 bg-[var(--danger-bg)] px-3.5 py-2.5 text-sm text-[var(--danger-fg)]" role="alert">
                    <x-ui.icon name="alert-circle" class="size-4 shrink-0" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    {{-- Mobile bottom tab bar --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-border bg-background/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-sm lg:hidden" aria-label="Mobile navigation">
        <div class="grid grid-cols-5">
            @foreach ($nav as [$label, $route, $icon])
                @php
                    $isActive = request()->routeIs($route) || ($route === 'log' && request()->routeIs('workouts.show'));
                @endphp
                <a href="{{ route($route) }}"
                   class="flex h-14 flex-col items-center justify-center gap-1 text-[11px] font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring
                   {{ $isActive ? 'text-foreground' : 'text-muted-foreground hover:text-foreground' }}">
                    <x-ui.icon :name="$icon" class="size-5 {{ $isActive ? 'text-primary' : '' }}" />
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </nav>
</body>
</html>
