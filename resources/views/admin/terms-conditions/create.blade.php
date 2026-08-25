@extends('layouts.admin')

@section('title', 'Add Terms & Conditions')
@section('page-title', 'Add Terms & Conditions')

@section('content')
    <x-form-header icon="file-earmark-check" title="Add Terms & Conditions" description="Create reusable terms to attach to quotations." :back="route('admin.terms-conditions.index')" color="success" />

    <form method="POST" action="{{ route('admin.terms-conditions.store') }}">
        @include('admin.terms-conditions._form')
    </form>
@endsection
