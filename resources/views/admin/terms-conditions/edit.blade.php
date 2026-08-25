@extends('layouts.admin')

@section('title', 'Edit Terms & Conditions')
@section('page-title', 'Edit Terms & Conditions')

@section('content')
    <x-form-header icon="file-earmark-check" :title="$termsCondition->title" description="Update the content and type." :back="route('admin.terms-conditions.index')" color="success" />

    <form method="POST" action="{{ route('admin.terms-conditions.update', $termsCondition) }}">
        @include('admin.terms-conditions._form')
    </form>
@endsection
