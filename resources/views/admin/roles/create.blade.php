@extends('layouts.app', ['title' => 'Tambah Role'])

@section('content')
    <section class="mb-6"><h1 class="text-3xl font-bold text-slate-950">Tambah Role</h1></section>
    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf
        @include('admin.roles._form')
    </form>
@endsection
