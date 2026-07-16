@extends('layouts.app', ['title' => 'Login'])

@section('content')
    <section class="mx-auto grid max-w-5xl gap-8 lg:grid-cols-[1fr_420px] lg:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Portal Project HKTekno</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-slate-950">Masuk untuk memantau project, report, dan aset layanan.</h1>
            <p class="mt-4 max-w-2xl text-slate-600">Admin mengelola website, server, database, guide, role, dan report. User memantau layanan serta mengirim pengaduan.</p>
        </div>

        <form class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" method="POST" action="{{ route('login.store') }}">
            @csrf

            <h2 class="text-xl font-semibold text-slate-950">Login</h2>

            <label class="mt-5 block">
                <span class="text-sm font-medium text-slate-700">Email</span>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>

            <label class="mt-4 block">
                <span class="text-sm font-medium text-slate-700">Password</span>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="password" name="password" required>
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

            <button class="mt-6 w-full rounded-md bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">Masuk</button>

            <p class="mt-4 text-center text-xs text-slate-500">Akun awal dibuat lewat database seeder.</p>
        </form>
    </section>
@endsection
