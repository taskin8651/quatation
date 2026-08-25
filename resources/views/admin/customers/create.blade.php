@extends('layouts.admin')

@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('content')
    <x-form-header icon="people" title="Add Customer" description="Add a new customer to start creating quotations for them." :back="route('admin.customers.index')" color="info" />

    <form method="POST" action="{{ route('admin.customers.store') }}">
        @include('admin.customers._form')
    </form>
@endsection
