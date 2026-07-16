@extends('layouts.app', ['title' => 'Edit Database'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Database Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Edit Database</h1>
        <p class="mt-2 max-w-2xl text-slate-600">Perbarui data {{ $database->name }}.</p>
    </section>
    <form method="POST" action="{{ route('admin.databases.update', $database) }}">
        @csrf
        @method('PUT')
        @include('admin.modules.databases._form')
    </form>
@endsection
