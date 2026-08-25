@extends('layouts.admin')

@section('title', 'Add Role')
@section('page-title', 'Add Role')

@section('content')
    <x-form-header icon="shield-lock" title="Add Role" description="Create a role and choose the permissions it grants." :back="route('admin.roles.index')" color="pink" />

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @include('admin.roles._form')
    </form>
@endsection
