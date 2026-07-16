@extends('layouts.app', ['title' => 'Edit Website'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Website Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Edit Website</h1>
        <p class="mt-2 max-w-2xl text-slate-600">Perbarui data {{ $website->name }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.websites.update', $website) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.modules.websites._form')
    </form>
@endsection
