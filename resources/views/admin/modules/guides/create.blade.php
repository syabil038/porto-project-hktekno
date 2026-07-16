@extends('layouts.app', ['title' => 'Tambah Guide'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Guide Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Tambah Guide</h1>
    </section>
    <form method="POST" action="{{ route('admin.guides.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.modules.guides._form')
    </form>
@endsection
