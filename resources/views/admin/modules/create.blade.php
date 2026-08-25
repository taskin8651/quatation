@extends('layouts.admin')

@section('title', 'Add Module')
@section('page-title', 'Add Module')

@section('content')
    <x-form-header icon="diagram-3" title="Add Module" description="Create a sub-group within a category." :back="route('admin.modules.index')" color="teal" />

    <form method="POST" action="{{ route('admin.modules.store') }}">
        @include('admin.modules._form')
    </form>
@endsection
