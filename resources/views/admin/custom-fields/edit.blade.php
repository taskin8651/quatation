@extends('layouts.admin')

@section('title', 'Edit Custom Field')
@section('page-title', 'Edit Custom Field')

@section('content')
    <x-form-header icon="input-cursor-text" :title="$customField->label" description="Update this field's type, options and requirement." :back="route('admin.custom-fields.index')" color="secondary" />

    <form method="POST" action="{{ route('admin.custom-fields.update', $customField) }}">
        @include('admin.custom-fields._form')
    </form>
@endsection
