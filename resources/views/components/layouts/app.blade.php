<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Residents' }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header class="border-b border-zinc-800 bg-zinc-900">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-5 gap-y-2 px-4 py-3">
            <span class="mr-4 font-medium text-zinc-100">{{ config('app.name') }}</span>
            @php
                $links = ['dashboard' => 'Dashboard', 'residents.index' => 'Residents', 'households' => 'Households'];
                if (auth()->user()->isAdmin()) $links['admin.users'] = 'Users';
            @endphp
            @foreach ($links as $route => $label)
                <a href="{{ route($route) }}" wire:navigate
                   class="{{ request()->routeIs(str_replace('.index', '', $route).'*') ? 'text-zinc-100' : 'text-zinc-400 hover:text-zinc-200' }}">{{ $label }}</a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="ml-auto flex items-center gap-3">
                @csrf
                <span class="text-zinc-500">{{ auth()->user()->name }}</span>
                <button class="text-zinc-400 hover:text-zinc-200">Log out</button>
            </form>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6">
        {{ $slot }}
    </main>
</body>
</html>
