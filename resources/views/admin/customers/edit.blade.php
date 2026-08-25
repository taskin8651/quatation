@extends('layouts.admin')

@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@section('content')
    <x-form-header icon="people" :title="$customer->name" description="Update contact details and address." :back="route('admin.customers.show', $customer)" color="info" />

    <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
        @include('admin.customers._form')
    </form>
@endsection
