@extends('layouts.app', ['title' => 'Tambah Website'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Website Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Tambah Website</h1>
        <p class="mt-2 max-w-2xl text-slate-600">Masukkan data website, relasi server/database, status, expired, dan thumbnail.</p>
    </section>

    <form method="POST" action="{{ route('admin.websites.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.modules.websites._form')
    </form>
@endsection
