@extends('layouts.app', ['title' => 'Edit Server'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Server Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Edit Server</h1>
        <p class="mt-2 max-w-2xl text-slate-600">Perbarui data {{ $server->name }}.</p>
    </section>
    <form method="POST" action="{{ route('admin.servers.update', $server) }}">
        @csrf
        @method('PUT')
        @include('admin.modules.servers._form')
    </form>
@endsection
