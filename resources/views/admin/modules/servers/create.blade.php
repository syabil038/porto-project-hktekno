@extends('layouts.app', ['title' => 'Tambah Server'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Server Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Tambah Server</h1>
        <p class="mt-2 max-w-2xl text-slate-600">Masukkan data server, credential, status, dan tanggal expired.</p>
    </section>
    <form method="POST" action="{{ route('admin.servers.store') }}">
        @csrf
        @include('admin.modules.servers._form')
    </form>
@endsection
