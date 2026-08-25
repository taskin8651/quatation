@extends('layouts.admin')

@section('title', 'Add User')
@section('page-title', 'Add User')

@section('content')
    <x-form-header icon="person-badge" title="Add User" description="Invite a new team member and assign their role." :back="route('admin.users.index')" color="teal" />

    <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
        @include('admin.users._form')
    </form>
@endsection
