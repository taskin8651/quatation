@extends('layouts.admin')

@section('title', 'Edit Module')
@section('page-title', 'Edit Module')

@section('content')
    <x-form-header icon="diagram-3" :title="$module->name" description="Update this module and its custom fields." :back="route('admin.modules.index')" color="teal" />

    <form method="POST" action="{{ route('admin.modules.update', $module) }}">
        @include('admin.modules._form')
    </form>
@endsection
