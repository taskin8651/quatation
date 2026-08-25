@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
    <x-form-header icon="grid" :title="$category->name" description="Update this category and its custom fields." :back="route('admin.categories.index')" color="violet" />

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
        @include('admin.categories._form')
    </form>
@endsection
