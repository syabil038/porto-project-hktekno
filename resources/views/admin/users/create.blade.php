@extends('layouts.app', ['title' => 'Tambah User'])

@section('content')
    <section class="mb-6"><h1 class="text-3xl font-bold text-slate-950">Tambah User</h1></section>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        @include('admin.users._form')
    </form>
@endsection
