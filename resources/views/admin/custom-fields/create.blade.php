@extends('layouts.admin')

@section('title', 'Add Custom Field')
@section('page-title', 'Add Custom Field')

@section('content')
    <x-form-header icon="input-cursor-text" title="Add Custom Field" description="Define a dynamic field to capture extra details on items." :back="route('admin.custom-fields.index')" color="secondary" />

    <form method="POST" action="{{ route('admin.custom-fields.store') }}">
        @include('admin.custom-fields._form')
    </form>
@endsection
