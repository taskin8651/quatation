@extends('layouts.admin')

@section('title', 'Add Expense')
@section('page-title', 'Add Expense')

@section('content')
    <x-form-header icon="wallet2" title="Add Expense" description="Record a payment going out — rent, salary, utilities and more." :back="route('admin.expenses.index')" color="danger" />

    <form method="POST" action="{{ route('admin.expenses.store') }}">
        @include('admin.expenses._form')
    </form>
@endsection
