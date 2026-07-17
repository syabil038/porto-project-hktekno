@extends('layouts.app', ['title' => 'Login'])

@section('content')
    <section class="mx-auto grid max-w-6xl overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm lg:grid-cols-[1.05fr_.95fr]">
        <div class="control-panel min-h-[560px] p-8 text-white lg:p-10">
            <div class="relative z-10 flex h-full flex-col justify-between gap-10">
                <div>
                    <a href="{{ route('display.index') }}" class="flex items-center gap-3">
                        <span class="hk-logo-mark"><span>HK</span></span>
                        <span>
                            <span class="block text-lg font-bold text-white">HKTekno ICC</span>
                            <span class="block text-xs font-semibold uppercase tracking-wide text-cyan-200">Infrastructure Control Center</span>
                        </span>
                    </a>

                    <div class="mt-14">
                        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-200">Enterprise Monitoring Portal</p>
                        <h1 class="mt-4 max-w-xl text-4xl font-bold tracking-tight text-white">Pantau aset digital dengan kontrol yang tenang dan terpercaya.</h1>
                        <p class="mt-4 max-w-xl text-slate-300">Satu portal untuk monitoring website, inventaris server, manajemen database, dokumentasi, dan incident reporting.</p>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['icon' => 'globe', 'label' => 'Website monitoring'],
                        ['icon' => 'server', 'label' => 'Server inventory'],
                        ['icon' => 'database', 'label' => 'Database management'],
                        ['icon' => 'file-text', 'label' => 'Incident reporting'],
                    ] as $feature)
                        <div class="rounded-md border border-white/10 bg-white/10 p-4">
                            <x-lucide :name="$feature['icon']" class="h-5 w-5 text-cyan-200" />
                            <p class="mt-3 text-sm font-bold text-white">{{ $feature['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <form class="flex flex-col justify-center p-8 lg:p-10" method="POST" action="{{ route('login.store') }}">
            @csrf

            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Secure Login</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-950">Masuk ke portal</h2>
            <p class="mt-2 text-sm text-slate-600">Gunakan akun yang diberikan oleh administrator HKTekno.</p>

            <label class="mt-8 block">
                <span class="text-sm font-bold text-slate-700">Email</span>
                <input class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>

            <label class="mt-5 block">
                <span class="text-sm font-bold text-slate-700">Password</span>
                <input class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="password" name="password" required>
            </label>

            <label class="mt-4 flex items-center gap-2 text-sm text-slate-600">
                <input class="rounded border-slate-300" type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            @if ($errors->any())
                <div class="mt-4 rounded-md border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <button class="mt-7 inline-flex w-full items-center justify-center gap-2 rounded-md bg-slate-900 px-4 py-3 text-sm font-bold text-white shadow-sm hover:bg-slate-800" type="submit">
                Masuk
                <x-lucide name="arrow-up-right" class="h-4 w-4" />
            </button>
        </form>
    </section>
@endsection
