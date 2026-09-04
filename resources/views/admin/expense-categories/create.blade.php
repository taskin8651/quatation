@extends('layouts.admin')

@section('title', 'Add Expense Category')
@section('page-title', 'Add Expense Category')

@section('content')
    <x-form-header icon="tags" title="Add Expense Category" description="Create a new way to group your expenses." :back="route('admin.expense-categories.index')" color="orange" />

    <form method="POST" action="{{ route('admin.expense-categories.store') }}">
        @include('admin.expense-categories._form')
    </form>
@endsection
