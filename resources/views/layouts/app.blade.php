<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Portal Project HKTekno' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen">
        <header class="border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <a href="{{ auth()->check() ? route('home') : route('login') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-lg bg-slate-900 text-sm font-bold text-white">HK</span>
                    <span>
                        <span class="block text-base font-semibold">Portal Project HKTekno</span>
                        <span class="block text-xs text-slate-500">Monitoring website, server, database, dan report</span>
                    </span>
                </a>

                <nav class="flex flex-wrap gap-2 text-sm font-medium">
                    @auth
                        <span class="rounded-md bg-slate-100 px-3 py-2 text-slate-600">
                            {{ auth()->user()->getRoleNames()->first() ? str(auth()->user()->getRoleNames()->first())->title() : 'No Role' }}
                        </span>
                        @role('client')
                            <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('client.dashboard') }}">Client</a>
                            @can('my-report.view')
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('client.reports.index') }}">My Reports</a>
                            @endcan
                        @endrole
                        @if (auth()->user()->hasAnyRole(['super admin', 'admin']))
                            <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.dashboard') }}">Admin</a>
                            @can('website.view')
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.websites.index') }}">Website</a>
                            @endcan
                            @can('server.view')
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.servers.index') }}">Server</a>
                            @endcan
                            @can('database.view')
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.databases.index') }}">Database</a>
                            @endcan
                            @can('guide.view')
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.guides.index') }}">Guide</a>
                            @endcan
                            @can('report.view')
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.reports.index') }}">Report</a>
                            @endcan
                            @role('super admin')
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.users.index') }}">Users</a>
                                <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('admin.roles.index') }}">Roles & Permissions</a>
                            @endrole
                        @endif
                    @endauth
                    <a class="rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-slate-950" href="{{ route('display.index') }}">Display</a>
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-md bg-slate-900 px-3 py-2 text-white shadow-sm hover:bg-slate-800" type="submit">Logout</button>
                        </form>
                    @else
                        <a class="rounded-md bg-slate-900 px-3 py-2 text-white shadow-sm hover:bg-slate-800" href="{{ route('login') }}">Login</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
