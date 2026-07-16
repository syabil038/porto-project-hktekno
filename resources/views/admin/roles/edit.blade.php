@extends('layouts.app', ['title' => 'Edit Role'])

@section('content')
    <section class="mb-6"><h1 class="text-3xl font-bold text-slate-950">Edit Role</h1></section>
    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf
        @method('PUT')
        @include('admin.roles._form')
    </form>
@endsection
