@extends('layouts.admin')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
    <x-form-header icon="shield-lock" :title="$role->name" description="Update which permissions this role grants." :back="route('admin.roles.index')" color="pink" />

    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @include('admin.roles._form')
    </form>
@endsection
