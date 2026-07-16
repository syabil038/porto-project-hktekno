@extends('layouts.app', ['title' => 'Edit Guide'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Guide Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Edit Guide</h1>
    </section>
    <form method="POST" action="{{ route('admin.guides.update', $guide) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.modules.guides._form')
    </form>
@endsection
