@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
    <x-form-header icon="person-badge" :title="$user->name" description="Update role, company and account status." :back="route('admin.users.index')" color="teal" />

    <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
        @include('admin.users._form')
    </form>
@endsection
