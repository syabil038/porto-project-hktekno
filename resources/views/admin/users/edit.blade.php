@extends('layouts.app', ['title' => 'Edit User'])

@section('content')
    <section class="mb-6"><h1 class="text-3xl font-bold text-slate-950">Edit User</h1></section>
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('admin.users._form')
    </form>
@endsection
