<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Portal Project HKTekno' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    @php
        $user = auth()->user();
        $role = $user?->getRoleNames()->first();
        $navItems = [];

        if ($user?->hasRole('client')) {
            $navItems[] = ['label' => 'Dashboard', 'route' => 'client.dashboard', 'icon' => 'layout-dashboard', 'active' => 'client.dashboard'];
            if ($user->can('my-report.view')) {
                $navItems[] = ['label' => 'My Reports', 'route' => 'client.reports.index', 'icon' => 'file-text', 'active' => 'client.reports.*'];
            }
        }

        if ($user?->hasAnyRole(['super admin', 'admin'])) {
            $navItems[] = ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'active' => 'admin.dashboard'];
            if ($user->can('website.view')) $navItems[] = ['label' => 'Website', 'route' => 'admin.websites.index', 'icon' => 'globe', 'active' => 'admin.websites.*'];
            if ($user->can('server.view')) $navItems[] = ['label' => 'Server', 'route' => 'admin.servers.index', 'icon' => 'server', 'active' => 'admin.servers.*'];
            if ($user->can('database.view')) $navItems[] = ['label' => 'Database', 'route' => 'admin.databases.index', 'icon' => 'database', 'active' => 'admin.databases.*'];
            if ($user->can('guide.view')) $navItems[] = ['label' => 'Guide', 'route' => 'admin.guides.index', 'icon' => 'book-open', 'active' => 'admin.guides.*'];
            if ($user->can('report.view')) $navItems[] = ['label' => 'Report', 'route' => 'admin.reports.index', 'icon' => 'file-text', 'active' => 'admin.reports.*'];
            if ($user->hasRole('super admin')) {
                $navItems[] = ['label' => 'Users', 'route' => 'admin.users.index', 'icon' => 'users', 'active' => 'admin.users.*'];
                $navItems[] = ['label' => 'Roles', 'route' => 'admin.roles.index', 'icon' => 'shield-check', 'active' => 'admin.roles.*'];
            }
        }

        $navItems[] = ['label' => 'Display', 'route' => 'display.index', 'icon' => 'display', 'active' => 'display.*'];
    @endphp

    @auth
        <div class="app-shell lg:grid lg:grid-cols-[280px_1fr]">
            <aside class="app-sidebar fixed inset-y-0 left-0 z-30 hidden w-[280px] flex-col border-r border-white/10 px-5 py-6 lg:flex">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-md bg-white text-sm font-bold text-slate-950 shadow-sm">HK</span>
                    <span>
                        <span class="block text-base font-bold text-white">HKTekno Portal</span>
                        <span class="block text-xs font-medium text-slate-400">Infrastructure Monitoring</span>
                    </span>
                </a>

                <nav class="mt-8 flex flex-1 flex-col gap-2">
                    @foreach ($navItems as $item)
                        <a class="app-nav-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}" href="{{ route($item['route']) }}">
                            <x-lucide :name="$item['icon']" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="rounded-md border border-white/10 bg-white/5 p-4">
                    <p class="text-xs font-semibold uppercase text-slate-400">Signed in as</p>
                    <p class="mt-2 truncate text-sm font-bold text-white">{{ $user->name }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $role ? str($role)->title() : 'No Role' }}</p>
                    <form class="mt-4" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="app-nav-link w-full border border-white/10 bg-white/5 text-left" type="submit">
                            <x-lucide name="log-out" />
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="min-w-0 lg:col-start-2">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
                    <div class="flex min-h-20 flex-col gap-4 px-5 py-4 sm:px-8 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Modern Infrastructure Dashboard</p>
                            <h1 class="mt-1 text-xl font-bold text-slate-950">{{ $title ?? 'Portal Project HKTekno' }}</h1>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-600">{{ now()->format('d M Y H:i') }}</span>
                            <span class="rounded-md bg-slate-900 px-3 py-2 text-sm font-semibold text-white">{{ $role ? str($role)->title() : 'No Role' }}</span>
                        </div>
                    </div>
                    <nav class="flex gap-2 overflow-x-auto border-t border-slate-200 px-5 py-3 lg:hidden">
                        @foreach ($navItems as $item)
                            <a class="inline-flex shrink-0 items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold {{ request()->routeIs($item['active']) ? 'bg-blue-50 text-blue-700' : 'text-slate-600' }}" href="{{ route($item['route']) }}">
                                <x-lucide :name="$item['icon']" class="h-4 w-4" />
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </header>

                <main class="mx-auto max-w-[1440px] px-5 py-8 sm:px-8">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <div class="app-shell">
            <header class="border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-5 sm:px-8 lg:flex-row lg:items-center lg:justify-between">
                    <a href="{{ route('login') }}" class="flex items-center gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-md bg-slate-900 text-sm font-bold text-white shadow-sm">HK</span>
                        <span>
                            <span class="block text-base font-bold text-slate-950">HKTekno Portal</span>
                            <span class="block text-xs font-medium text-slate-500">Infrastructure Monitoring</span>
                        </span>
                    </a>
                    <nav class="flex flex-wrap gap-2 text-sm font-semibold">
                        <a class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('display.index') }}">
                            <x-lucide name="display" class="h-4 w-4" />
                            Display
                        </a>
                        <a class="inline-flex items-center gap-2 rounded-md bg-slate-900 px-4 py-2 text-white shadow-sm hover:bg-slate-800" href="{{ route('login') }}">Login</a>
                    </nav>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
                @yield('content')
            </main>
        </div>
    @endauth
</body>
</html>
