@extends('layouts.app', ['title' => 'Tambah Database'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Database Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Tambah Database</h1>
        <p class="mt-2 max-w-2xl text-slate-600">Masukkan data koneksi database dan relasinya.</p>
    </section>
    <form method="POST" action="{{ route('admin.databases.store') }}">
        @csrf
        @include('admin.modules.databases._form')
    </form>
@endsection
