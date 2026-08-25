@extends('layouts.admin')

@section('title', 'Add Category')
@section('page-title', 'Add Category')

@section('content')
    <x-form-header icon="grid" title="Add Category" description="Create a new top-level catalog group." :back="route('admin.categories.index')" color="violet" />

    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
        @include('admin.categories._form')
    </form>
@endsection
